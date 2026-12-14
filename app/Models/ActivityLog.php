<?php

namespace App\Models;

use App\Models\Concerns\HasAutoIncrementId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use MongoDB\Laravel\Eloquent\Model;

class ActivityLog extends Model
{
    use HasAutoIncrementId, HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'actor_name',
        'actor_email',
        'actor_role',
        'action',
        'category',
        'description',
        'subject_type',
        'subject_id',
        'ip_address',
        'metadata',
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
            'subject_id' => 'integer',
            'metadata' => 'array',
        ];
    }

    /**
     * Get the user who performed this activity.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Record a user activity event safely without disrupting primary workflows.
     *
     * @param  array<string, mixed>  $metadata
     */
    public static function record(
        ?User $user,
        string $action,
        string $category,
        string $description,
        ?string $subjectType = null,
        ?int $subjectId = null,
        array $metadata = [],
        ?string $ipAddress = null,
    ): ?self {
        $payload = [
            'user_id' => $user?->id,
            'actor_name' => $user?->name ?? 'System / Guest',
            'actor_email' => $user?->email,
            'actor_role' => $user?->role ?? 'guest',
            'action' => $action,
            'category' => $category,
            'description' => $description,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'ip_address' => $ipAddress ?? request()?->ip(),
            'metadata' => $metadata !== [] ? $metadata : null,
        ];

        if ($category === 'navigation' || $action === 'notifications_viewed') {
            defer(static function () use ($payload): void {
                try {
                    static::create($payload);
                } catch (\Throwable) {
                    // Keep primary workflows resilient if activity logging fails.
                }
            });

            return null;
        }

        try {
            return static::create($payload);
        } catch (\Throwable) {
            return null;
        }
    }
}
