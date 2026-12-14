<?php

namespace App\Models;

use App\Models\Concerns\HasAutoIncrementId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use MongoDB\Laravel\Eloquent\Model;

class ChatMessage extends Model
{
    use HasAutoIncrementId, HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'sender_name',
        'sender_email',
        'recipient_email',
        'subject',
        'message',
        'emailed_at',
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
            'emailed_at' => 'datetime',
        ];
    }

    /**
     * Get the user who sent this chat message.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
