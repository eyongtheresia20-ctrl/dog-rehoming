<?php

namespace App\Models;

use App\Models\Concerns\HasAutoIncrementId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use MongoDB\Laravel\Eloquent\Model;

class Payment extends Model
{
    use HasAutoIncrementId, HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'adoption_application_id',
        'user_id',
        'dog_id',
        'amount',
        'payment_method',
        'transaction_reference',
        'proof_image',
        'payment_account_details',
        'provider_instructions',
        'account_sent_at',
        'client_submitted_at',
        'status',
        'paid_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'adoption_application_id' => 'integer',
            'user_id' => 'integer',
            'dog_id' => 'integer',
            'amount' => 'integer',
            'account_sent_at' => 'datetime',
            'client_submitted_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Get the adoption application associated with this payment.
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(AdoptionApplication::class, 'adoption_application_id');
    }

    /**
     * Get the user who made this payment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the dog associated with this payment.
     */
    public function dog(): BelongsTo
    {
        return $this->belongsTo(Dog::class);
    }
}
