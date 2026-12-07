<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class UserNotification extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'dog_id',
        'application_id',
        'type',
        'title',
        'message',
        'link_url',
        'read_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    /**
     * Get the recipient user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the related dog if present.
     */
    public function dog(): BelongsTo
    {
        return $this->belongsTo(Dog::class);
    }

    /**
     * Get the related adoption application if present.
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(AdoptionApplication::class, 'application_id');
    }

    /**
     * Check whether this notification has been read/dismissed.
     */
    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    /**
     * Bulk insert database notifications for a set of user IDs.
     *
     * @param  iterable<int, int>  $userIds
     */
    public static function notifyUsers(
        iterable $userIds,
        string $type,
        string $title,
        string $message,
        ?string $linkUrl = null,
        ?int $dogId = null,
        ?int $applicationId = null,
    ): void {
        try {
            $now = now();
            $rows = [];

            foreach ($userIds as $userId) {
                if (! $userId) {
                    continue;
                }

                $rows[] = [
                    'user_id' => (int) $userId,
                    'dog_id' => $dogId,
                    'application_id' => $applicationId,
                    'type' => $type,
                    'title' => $title,
                    'message' => $message,
                    'link_url' => $linkUrl,
                    'read_at' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if ($rows !== []) {
                static::insert($rows);
                Cache::put('ver_activity', ((int) Cache::get('ver_activity', 1)) + 1, 86400);
            }
        } catch (\Throwable) {
            // Keep primary workflows resilient if notifications fail to persist
        }
    }

    /**
     * Notify clients (and admins) when an available dog is listed or becomes available.
     */
    public static function notifyDogAvailable(Dog $dog, ?User $actor = null, bool $isNew = true): void
    {
        $recipients = User::whereIn('role', ['client', 'admin'])->get(['id', 'role']);
        $actionVerb = $isNew ? 'New dog added' : 'Dog now available';
        $title = "{$actionVerb}: {$dog->name}";
        $clientMessage = "{$dog->name} ({$dog->breed} · {$dog->age}) in {$dog->city} is now available for adoption.";
        $adminMessage = ($actor?->name ?? 'Shelter')." listed {$dog->name} ({$dog->formattedCode()}) in {$dog->city}.";
        $clientLink = route('adoption.create', $dog, false);
        $adminLink = route('admin.dogs', [], false);
        $now = now();
        $rows = [];

        foreach ($recipients as $recipient) {
            if ($recipient->role === 'admin') {
                if ($actor !== null && (int) $recipient->id === (int) $actor->id) {
                    continue;
                }
                $rows[] = [
                    'user_id' => (int) $recipient->id,
                    'dog_id' => $dog->id,
                    'application_id' => null,
                    'type' => 'dog_available',
                    'title' => $title,
                    'message' => $adminMessage,
                    'link_url' => $adminLink,
                    'read_at' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            } else {
                $rows[] = [
                    'user_id' => (int) $recipient->id,
                    'dog_id' => $dog->id,
                    'application_id' => null,
                    'type' => 'dog_available',
                    'title' => $title,
                    'message' => $clientMessage,
                    'link_url' => $clientLink,
                    'read_at' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        try {
            if ($rows !== []) {
                static::insert($rows);
                Cache::put('ver_activity', ((int) Cache::get('ver_activity', 1)) + 1, 86400);
            }
        } catch (\Throwable) {
            // Keep primary workflows resilient if notifications fail to persist
        }
    }

    /**
     * Notify the dog's provider and platform admins when a new adoption application is submitted.
     */
    public static function notifyApplicationSubmitted(AdoptionApplication $application): void
    {
        $dog = $application->dog;
        $applicantName = $application->full_name ?? $application->applicant_name ?? 'An adopter';

        $adminIds = User::where('role', 'admin')->pluck('id')->all();
        static::notifyUsers(
            $adminIds,
            'application_submitted',
            "New application {$application->formattedCode()}",
            "{$applicantName} applied to adopt ".($dog?->name ?? 'a dog').'.',
            route('admin.applications', [], false),
            $dog?->id,
            $application->id
        );

        if ($dog) {
            $providerIds = User::where('role', 'provider')
                ->where(function ($q) use ($dog) {
                    if ($dog->user_id) {
                        $q->where('id', $dog->user_id);
                    }
                    if ($dog->provider_name) {
                        $q->orWhere('name', $dog->provider_name);
                    }
                })
                ->pluck('id')
                ->all();

            static::notifyUsers(
                $providerIds,
                'application_submitted',
                "New request for {$dog->name}",
                "{$applicantName} submitted application {$application->formattedCode()} for {$dog->name}.",
                route('provider.applications', [], false),
                $dog->id,
                $application->id
            );
        }
    }

    /**
     * Notify the applicant client when their application status is updated.
     */
    public static function notifyApplicationDecision(AdoptionApplication $application, string $statusLabel, string $dogStateNote = ''): void
    {
        if (! $application->user_id) {
            return;
        }

        $dogName = $application->dog?->name ?? 'your chosen dog';
        $message = "Your application {$application->formattedCode()} for {$dogName} was updated to {$statusLabel}.".($dogStateNote !== '' ? $dogStateNote : '');

        static::notifyUsers(
            [$application->user_id],
            'application_updated',
            "Application {$statusLabel}: {$dogName}",
            trim($message),
            route('client.adoption', [], false),
            $application->dog_id,
            $application->id
        );
    }

    /**
     * Dispatch a single-round-trip bulk notification to admins and the dog's provider.
     *
     * @param  callable(bool): array{title: string, message: string, link_url: string}  $buildPayload
     */
    private static function notifyAdminsAndDogProvider(AdoptionApplication $application, string $type, callable $buildPayload): void
    {
        $dog = $application->dog;
        $recipients = User::where(function ($q) use ($dog): void {
            $q->where('role', 'admin');
            if ($dog) {
                $q->orWhere(function ($pq) use ($dog): void {
                    $pq->where('role', 'provider')
                        ->where(function ($match) use ($dog): void {
                            if ($dog->user_id) {
                                $match->where('id', $dog->user_id);
                            }
                            if ($dog->provider_name) {
                                $match->orWhere('name', $dog->provider_name);
                            }
                        });
                });
            }
        })->get(['id', 'role']);

        $now = now();
        $rows = [];
        foreach ($recipients as $recipient) {
            $isAdmin = $recipient->role === 'admin';
            $payload = $buildPayload($isAdmin);
            $rows[] = [
                'user_id' => (int) $recipient->id,
                'dog_id' => $dog?->id,
                'application_id' => $application->id,
                'type' => $type,
                'title' => $payload['title'],
                'message' => $payload['message'],
                'link_url' => $payload['link_url'],
                'read_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        try {
            if ($rows !== []) {
                static::insert($rows);
                Cache::put('ver_activity', ((int) Cache::get('ver_activity', 1)) + 1, 86400);
            }
        } catch (\Throwable) {
            // Keep primary workflows resilient if notifications fail to persist
        }
    }

    /**
     * Notify provider and admins when a client requests payment account details for a chosen method.
     */
    public static function notifyPaymentRequested(AdoptionApplication $application, int $amount, string $method, ?string $clientNote = null): void
    {
        $dogName = $application->dog?->name ?? 'Dog';
        $payer = $application->full_name ?? $application->applicant_name ?? 'Client';
        $formattedAmount = '$'.number_format($amount);
        $notePart = $clientNote ? " (Client handle/note: {$clientNote})" : '';

        static::notifyAdminsAndDogProvider($application, 'payment_requested', fn (bool $isAdmin): array => [
            'title' => $isAdmin ? "Payment requested: {$application->formattedCode()}" : "Send {$method} account for {$dogName}",
            'message' => $isAdmin
                ? "{$payer} chose {$method} to pay {$formattedAmount} for {$dogName}{$notePart}. Send payment account details."
                : "{$payer} wants to pay {$formattedAmount} via {$method}{$notePart} for {$application->formattedCode()}. Send your payment account details.",
            'link_url' => route($isAdmin ? 'admin.applications' : 'provider.applications', [], false),
        ]);
    }

    /**
     * Notify client when provider sends payment account details.
     */
    public static function notifyPaymentAccountSent(AdoptionApplication $application, Payment $payment): void
    {
        if (! $application->user_id) {
            return;
        }

        $dogName = $application->dog?->name ?? 'your chosen dog';
        $formattedAmount = '$'.number_format((int) $payment->amount);
        $instructions = $payment->provider_instructions ? " Note: {$payment->provider_instructions}" : '';

        static::notifyUsers(
            [$application->user_id],
            'payment_account_sent',
            "Payment account sent for {$dogName}",
            "Send {$formattedAmount} via {$payment->payment_method} to: {$payment->payment_account_details}.{$instructions}",
            route('client.adoption', [], false),
            $application->dog_id,
            $application->id
        );
    }

    /**
     * Notify provider and admins when client marks payment as sent.
     */
    public static function notifyPaymentSubmittedByClient(AdoptionApplication $application, Payment $payment): void
    {
        $dogName = $application->dog?->name ?? 'Dog';
        $payer = $application->full_name ?? $application->applicant_name ?? 'Client';
        $formattedAmount = '$'.number_format((int) $payment->amount);

        static::notifyAdminsAndDogProvider($application, 'payment_submitted', fn (bool $isAdmin): array => [
            'title' => $isAdmin ? "Payment sent by client: {$application->formattedCode()}" : "Verify {$payment->payment_method} payment for {$dogName}",
            'message' => $isAdmin
                ? "{$payer} marked {$formattedAmount} via {$payment->payment_method} ({$payment->transaction_reference}) as sent for {$dogName}. Verify and confirm."
                : "{$payer} marked {$formattedAmount} ({$payment->transaction_reference}) as sent. Confirm once received.",
            'link_url' => route($isAdmin ? 'admin.applications' : 'provider.applications', [], false),
        ]);
    }

    /**
     * Notify provider and admins when a client sends a chat message.
     */
    public static function notifyChatMessageReceived(ChatMessage $chatMessage): void
    {
        $recipients = User::whereIn('role', ['provider', 'admin'])->get(['id', 'role']);
        $preview = str($chatMessage->message)->limit(90)->toString();
        $now = now();
        $rows = [];

        foreach ($recipients as $recipient) {
            $rows[] = [
                'user_id' => (int) $recipient->id,
                'dog_id' => null,
                'application_id' => null,
                'type' => 'client_chat',
                'title' => "Chat from {$chatMessage->sender_name}",
                'message' => "{$chatMessage->sender_email}: {$preview}",
                'link_url' => route($recipient->role === 'admin' ? 'admin.notifications' : 'provider.notifications', [], false),
                'read_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        try {
            if ($rows !== []) {
                static::insert($rows);
                Cache::put('ver_activity', ((int) Cache::get('ver_activity', 1)) + 1, 86400);
            }
        } catch (\Throwable) {
            // Keep primary workflows resilient if notifications fail to persist
        }
    }

    /**
     * Notify provider and admins when a client confirms adoption fee payment.
     */
    public static function notifyPaymentCompleted(AdoptionApplication $application, int $amount, string $method, string $reference): void
    {
        $dogName = $application->dog?->name ?? 'Dog';
        $payer = $application->full_name ?? $application->applicant_name ?? 'Client';
        $formattedAmount = '$'.number_format($amount);

        static::notifyAdminsAndDogProvider($application, 'payment_completed', fn (bool $isAdmin): array => [
            'title' => $isAdmin ? "Payment confirmed: {$application->formattedCode()}" : "Payment confirmed for {$dogName}",
            'message' => $isAdmin
                ? "{$payer} paid {$formattedAmount} via {$method} ({$reference}) for {$dogName}."
                : "{$payer} paid {$formattedAmount} ({$reference}) for {$application->formattedCode()}.",
            'link_url' => route($isAdmin ? 'admin.applications' : 'provider.applications', [], false),
        ]);
    }
}
