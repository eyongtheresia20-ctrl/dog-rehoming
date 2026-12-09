<?php

namespace App\Http\Controllers;

use App\Mail\ClientChatMessageMail;
use App\Models\ChatMessage;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ChatController extends Controller
{
    /**
     * Store a client chat message and email it to the sanctuary support address.
     */
    public function send(Request $request): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        $rules = [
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

        $chatMessage = ChatMessage::create([
            'user_id' => $user?->id,
            'sender_name' => $senderName,
            'sender_email' => $senderEmail,
            'recipient_email' => $recipientEmail,
            'subject' => isset($validated['subject']) && trim((string) $validated['subject']) !== ''
                ? trim((string) $validated['subject'])
                : 'Adoption & Payment Support Chat',
            'message' => trim((string) $validated['message']),
        ]);

        defer(static function () use ($recipientEmail, $chatMessage): void {
            try {
                Mail::to($recipientEmail)->send(new ClientChatMessageMail($chatMessage));
                $chatMessage->update(['emailed_at' => now()]);
            } catch (\Throwable $e) {
                report($e);
            }

            UserNotification::notifyChatMessageReceived($chatMessage);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'sent' => true,
                'message' => [
                    'id' => $chatMessage->id,
                    'sender_name' => $chatMessage->sender_name,
                    'sender_email' => $chatMessage->sender_email,
                    'recipient_email' => $chatMessage->recipient_email,
                    'subject' => $chatMessage->subject,
                    'message' => $chatMessage->message,
                    'created_at_label' => ($chatMessage->created_at ?? now())->format('M d, H:i'),
                ],
                'notice' => "Message sent to {$recipientEmail}.",
            ]);
        }

        return redirect()->back()->with('success', "Your message has been sent to {$recipientEmail}!");
    }
}
