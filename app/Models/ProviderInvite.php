<?php

namespace App\Models;

use App\Models\Concerns\HasAutoIncrementId;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use MongoDB\Laravel\Eloquent\Model;

class ProviderInvite extends Model
{
    use HasAutoIncrementId;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'token_hash',
        'created_by',
        'expires_at',
        'used_at',
        'used_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_by' => 'integer',
            'used_by' => 'integer',
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    /**
     * Admin user who generated this invite.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Provider user who consumed this invite.
     */
    public function consumer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'used_by');
    }

    /**
     * Hash a plain invite token using SHA-256 so raw tokens are never stored in MongoDB.
     */
    public static function hashToken(string $plainToken): string
    {
        return hash('sha256', trim($plainToken));
    }

    /**
     * Create a new single-use dog provider invite and return the model plus plain token.
     *
     * @return array{invite: self, plain_token: string}
     */
    public static function issueForAdmin(User $admin, int $ttlHours = 24): array
    {
        $plainToken = bin2hex(random_bytes(20));

        $invite = static::create([
            'token_hash' => static::hashToken($plainToken),
            'created_by' => $admin->id,
            'expires_at' => now()->addHours($ttlHours),
            'used_at' => null,
            'used_by' => null,
        ]);

        return [
            'invite' => $invite,
            'plain_token' => $plainToken,
        ];
    }

    /**
     * Find an active (unused and unexpired) invite matching the provided plain token.
     */
    public static function findActive(string $plainToken): ?self
    {
        $trimmed = trim($plainToken);
        if ($trimmed === '') {
            return null;
        }

        $invite = static::where('token_hash', static::hashToken($trimmed))
            ->whereNull('used_at')
            ->first();

        if (! $invite) {
            return null;
        }

        if ($invite->expires_at instanceof Carbon && $invite->expires_at->isPast()) {
            return null;
        }

        return $invite;
    }

    /**
     * Atomically mark this invite as consumed so it can never be used a second time.
     */
    public function consumeOnce(): bool
    {
        $updated = static::where('_id', $this->id)
            ->whereNull('used_at')
            ->update([
                'used_at' => now(),
            ]);

        return $updated > 0;
    }
}
