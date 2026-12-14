<?php

namespace App\Http\Controllers;

use App\Mail\ClientChatMessageMail;
use App\Models\ActivityLog;
use App\Models\ChatMessage;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ChatController extends Controller
{
    /**
     * Store a client message and email it to the dog provider's Gmail inbox (with Reply-To set to client's email).
     */
    public function send(Request $request): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        $rules = [
            'provider_id' => ['nullable', 'integer'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ];

        if (! $user) {
            $rules['sender_name'] = ['required', 'string', 'max:120'];
            $rules['sender_email'] = ['required', 'email', 'max:255'];
        }

        $validated = $request->validate($rules);

        $senderName = $user?->name ?? (string) $validated['sender_name'];
        $senderEmail = $user?->email ?? (string) $validated['sender_email'];
        $recipientEmail = (string) config('services.support.email', 'tarakarkidoodlesrescueandrehom@gmail.com');

        if (! empty($validated['provider_id'])) {
            $targetProvider = User::where('_id', (int) $validated['provider_id'])
                ->where('role', 'provider')
                ->first();
            if ($targetProvider && filter_var($targetProvider->email, FILTER_VALIDATE_EMAIL)) {
                $recipientEmail = (string) $targetProvider->email;
            }
        }

        $subject = isset($validated['subject']) && trim((string) $validated['subject']) !== ''
            ? trim((string) $validated['subject'])
            : 'Adoption & Payment Support';
        $messageText = trim((string) $validated['message']);

        $chatMessage = ChatMessage::create([
            'user_id' => $user?->id,
            'sender_name' => $senderName,
            'sender_email' => $senderEmail,
            'recipient_email' => $recipientEmail,
            'subject' => $subject,
            'message' => $messageText,
        ]);

        $ipAddress = $request->ip();
        ActivityLog::record(
            $user,
            'chat_sent',
            'chat',
            "{$senderName} sent a Gmail message to {$recipientEmail}: \"".str($chatMessage->message)->limit(80)->toString().'"',
            ChatMessage::class,
            $chatMessage->id,
            [],
            $ipAddress
        );

        defer(static function () use ($recipientEmail, $chatMessage): void {
            try {
                Mail::to($recipientEmail)->send(new ClientChatMessageMail($chatMessage));
                $chatMessage->update(['emailed_at' => now()]);
            } catch (\Throwable $e) {
                report($e);
            }

            UserNotification::notifyChatMessageReceived($chatMessage);
        });

        $gmailUrl = 'https://mail.google.com/mail/?view=cm&fs=1'
            .'&to='.rawurlencode($recipientEmail)
            .'&su='.rawurlencode('[Goldendoodle Rehoming] '.$subject)
            .'&body='.rawurlencode($messageText);

        if ($request->expectsJson()) {
            return response()->json([
                'sent' => true,
                'gmail_url' => $gmailUrl,
                'message' => [
                    'id' => $chatMessage->id,
                    'sender_name' => $chatMessage->sender_name,
                    'sender_email' => $chatMessage->sender_email,
                    'recipient_email' => $chatMessage->recipient_email,
                    'subject' => $chatMessage->subject,
                    'message' => $chatMessage->message,
                    'created_at_label' => ($chatMessage->created_at ?? now())->format('M d, H:i'),
                ],
                'notice' => "Email sent to {$recipientEmail}. Check your Gmail for the provider's reply!",
            ]);
        }

        return redirect()->back()->with('success', "Your email has been sent to {$recipientEmail}!");
    }
}
