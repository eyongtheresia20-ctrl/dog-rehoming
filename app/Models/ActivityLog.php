<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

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

        defer(static function () use ($payload): void {
            try {
                static::create($payload);
            } catch (\Throwable) {
                // Keep primary workflows resilient if activity logging fails.
            }
        });

        return null;
    }
}
