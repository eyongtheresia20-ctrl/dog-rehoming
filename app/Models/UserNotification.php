<?php

namespace App\Models;

use App\Models\Concerns\HasAutoIncrementId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use MongoDB\BSON\UTCDateTime;
use MongoDB\Laravel\Eloquent\Model;

class UserNotification extends Model
{
    use HasAutoIncrementId, HasFactory, SoftDeletes;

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
            'user_id' => 'integer',
            'dog_id' => 'integer',
            'application_id' => 'integer',
            'read_at' => 'datetime',
        ];
    }

    /**
     * Get the recipient user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * Get the related dog if present.
     */
    public function dog(): BelongsTo
    {
        return $this->belongsTo(Dog::class)->withTrashed();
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
            $validUserIds = [];
            foreach ($userIds as $userId) {
                if ($userId) {
                    $validUserIds[] = (int) $userId;
                }
            }

            if ($validUserIds === []) {
                return;
            }

            $now = new UTCDateTime(now());
            $nextId = static::nextAutoIncrementIdRange('user_notifications', count($validUserIds));
            $rows = [];

            foreach ($validUserIds as $userId) {
                $rows[] = [
                    '_id' => $nextId++,
                    'user_id' => $userId,
                    'dog_id' => $dogId !== null ? (int) $dogId : null,
                    'application_id' => $applicationId !== null ? (int) $applicationId : null,
                    'type' => $type,
                    'title' => $title,
                    'message' => $message,
                    'link_url' => $linkUrl,
                    'read_at' => null,
                    'deleted_at' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            static::insert($rows);
            Cache::put('ver_notifs', ((int) Cache::get('ver_notifs', 1)) + 1, 86400);
        } catch (\Throwable) {
            // Keep primary workflows resilient if notifications fail to persist
        }
    }

    /**
     * Send an informational platform-event notification to all administrators.
     */
    public static function notifyAdmins(
        string $type,
        string $title,
        string $message,
        ?string $linkUrl = null,
        ?int $dogId = null,
        ?int $applicationId = null,
    ): void {
        $adminIds = User::where('role', 'admin')->get(['_id'])->map(static fn (User $u): int => (int) $u->id)->all();

        static::notifyUsers(
            $adminIds,
            $type,
            $title,
            $message,
            $linkUrl,
            $dogId,
            $applicationId
        );
    }

    /**
     * Notify adopter clients and administrators when a dog is listed or becomes available.
     */
    public static function notifyDogAvailable(Dog $dog, ?User $actor = null, bool $isNew = true): void
    {
        try {
            $recipients = User::whereIn('role', ['client', 'admin'])->get(['_id', 'role']);
            if ($recipients->isEmpty()) {
                return;
            }

            $actionVerb = $isNew ? 'New dog added' : 'Dog now available';
            $title = "{$actionVerb}: {$dog->name}";
            $clientMessage = "{$dog->name} ({$dog->breed} · {$dog->age}) in {$dog->city} is now available for adoption.";
            $clientLink = route('adoption.create', $dog, false);
            $actorName = $actor?->name ?? ($dog->provider_name ?: 'A provider');
            $adminMessage = "{$actorName} listed {$dog->name} ({$dog->breed}) in {$dog->city}.";
            $adminLink = route('admin.dogs', [], false);

            $now = new UTCDateTime(now());
            $nextId = static::nextAutoIncrementIdRange('user_notifications', $recipients->count());
            $rows = [];

            foreach ($recipients as $recipient) {
                $isAdmin = $recipient->role === 'admin';
                $rows[] = [
                    '_id' => $nextId++,
                    'user_id' => (int) $recipient->id,
                    'dog_id' => (int) $dog->id,
                    'application_id' => null,
                    'type' => 'dog_available',
                    'title' => $title,
                    'message' => $isAdmin ? $adminMessage : $clientMessage,
                    'link_url' => $isAdmin ? $adminLink : $clientLink,
                    'read_at' => null,
                    'deleted_at' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            static::insert($rows);
            Cache::put('ver_notifs', ((int) Cache::get('ver_notifs', 1)) + 1, 86400);
        } catch (\Throwable) {
            // Keep primary workflows resilient if notifications fail to persist
        }
    }

    /**
     * Notify administrators when a dog provider deletes a dog listing (soft-deleted in DB).
     */
    public static function notifyDogDeleted(Dog $dog, User $actor): void
    {
        static::notifyAdmins(
            'dog_deleted',
            "Dog removed by provider: {$dog->name}",
            "{$actor->name} deleted {$dog->name} ({$dog->formattedCode()}) from the platform.",
            route('admin.logs', [], false),
            $dog->id,
            null
        );
    }

    /**
     * Notify the dog's provider and administrators when a new adoption application is submitted.
     */
    public static function notifyApplicationSubmitted(AdoptionApplication $application): void
    {
        $dog = $application->dog;
        if (! $dog) {
            return;
        }

        $applicantName = $application->full_name ?? $application->applicant_name ?? 'An adopter';
        $providerIds = User::where('role', 'provider')
            ->where(function ($q) use ($dog): void {
                if ($dog->user_id) {
                    $q->where('_id', (int) $dog->user_id);
                } elseif ($dog->provider_name) {
                    $q->where('name', $dog->provider_name);
                }
            })
            ->get(['_id'])
            ->map(static fn (User $u): int => (int) $u->id)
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

        static::notifyAdmins(
            'application_submitted',
            "New application {$application->formattedCode()}",
            "{$applicantName} applied for {$dog->name}.",
            route('admin.applications', [], false),
            $dog->id,
            $application->id
        );
    }

    /**
     * Notify the concerned client of their decision and send administrators an oversight summary of the provider's action.
     */
    public static function notifyApplicationDecision(AdoptionApplication $application, string $statusLabel, string $dogStateNote = '', ?User $actor = null): void
    {
        $dogName = $application->dog?->name ?? 'your chosen dog';

        if ($application->user_id) {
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

        $actorName = $actor?->name ?? ($application->dog?->provider_name ?: 'Dog Provider');
        $applicantName = $application->full_name ?? $application->applicant_name ?? 'Client';
        static::notifyAdmins(
            'admin_application_decision',
            "Application {$statusLabel}: {$application->formattedCode()}",
            "{$actorName} marked {$application->formattedCode()} ({$applicantName} for {$dogName}) as {$statusLabel}.",
            route('admin.applications', [], false),
            $application->dog_id,
            $application->id
        );
    }

    /**
     * Dispatch a notification strictly to the dog's provider (never to admins; admins track actions in Activity Logs).
     */
    private static function notifyDogProvider(AdoptionApplication $application, string $type, string $title, string $message): void
    {
        $dog = $application->dog;
        if (! $dog) {
            return;
        }

        $providerIds = User::where('role', 'provider')
            ->where(function ($match) use ($dog): void {
                if ($dog->user_id) {
                    $match->where('_id', (int) $dog->user_id);
                } elseif ($dog->provider_name) {
                    $match->where('name', $dog->provider_name);
                }
            })
            ->get(['_id'])
            ->map(static fn (User $u): int => (int) $u->id)
            ->all();

        static::notifyUsers(
            $providerIds,
            $type,
            $title,
            $message,
            route('provider.applications', [], false),
            $dog->id,
            $application->id
        );
    }

    /**
     * Notify only the dog's provider when a client requests payment account details for a chosen method.
     */
    public static function notifyPaymentRequested(AdoptionApplication $application, int $amount, string $method, ?string $clientNote = null): void
    {
        $dogName = $application->dog?->name ?? 'Dog';
        $payer = $application->full_name ?? $application->applicant_name ?? 'Client';
        $formattedAmount = '$'.number_format($amount);
        $notePart = $clientNote ? " (Client handle/note: {$clientNote})" : '';

        static::notifyDogProvider(
            $application,
            'payment_requested',
            "Send {$method} account for {$dogName}",
            "{$payer} wants to pay {$formattedAmount} via {$method}{$notePart} for {$application->formattedCode()}. Send your payment account details."
        );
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
     * Notify only the dog's provider when client marks payment as sent.
     */
    public static function notifyPaymentSubmittedByClient(AdoptionApplication $application, Payment $payment): void
    {
        $dogName = $application->dog?->name ?? 'Dog';
        $payer = $application->full_name ?? $application->applicant_name ?? 'Client';
        $formattedAmount = '$'.number_format((int) $payment->amount);

        static::notifyDogProvider(
            $application,
            'payment_submitted',
            "Verify {$payment->payment_method} payment for {$dogName}",
            "{$payer} marked {$formattedAmount} ({$payment->transaction_reference}) as sent. Confirm once received."
        );
    }

    /**
     * Notify dog providers when a client sends a support chat message.
     * Administrators see the chat event in Activity Logs.
     */
    public static function notifyChatMessageReceived(ChatMessage $chatMessage): void
    {
        $providerIds = User::where('role', 'provider')->get(['_id'])->map(static fn (User $u): int => (int) $u->id)->all();
        $preview = str($chatMessage->message)->limit(90)->toString();

        static::notifyUsers(
            $providerIds,
            'client_chat',
            "Chat from {$chatMessage->sender_name}",
            "{$chatMessage->sender_email}: {$preview}",
            route('provider.notifications', [], false),
            null,
            null
        );
    }

    /**
     * Notify the dog's provider and administrators when adoption fee payment is confirmed.
     */
    public static function notifyPaymentCompleted(AdoptionApplication $application, int $amount, string $method, string $reference): void
    {
        $dogName = $application->dog?->name ?? 'Dog';
        $payer = $application->full_name ?? $application->applicant_name ?? 'Client';
        $formattedAmount = '$'.number_format($amount);

        static::notifyDogProvider(
            $application,
            'payment_completed',
            "Payment confirmed for {$dogName}",
            "{$payer} paid {$formattedAmount} ({$reference}) for {$application->formattedCode()}."
        );

        static::notifyAdmins(
            'payment_completed',
            "Payment confirmed: {$application->formattedCode()}",
            "{$payer} paid {$formattedAmount} via {$method} ({$reference}) for {$dogName}.",
            route('admin.applications', [], false),
            $application->dog_id,
            $application->id
        );
    }
}
