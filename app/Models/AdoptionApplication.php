<?php

namespace App\Models;

use App\Models\Concerns\HasAutoIncrementId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use MongoDB\Laravel\Eloquent\Model;

class AdoptionApplication extends Model
{
    use HasAutoIncrementId, HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'dog_id',
        'applicant_name',
        'applicant_email',
        'applicant_phone',
        'home_environment',
        'care_plan',
        'full_name',
        'phone',
        'email',
        'age',
        'date_of_birth',
        'country',
        'city',
        'address',
        'accommodation_type',
        'has_outdoor_space',
        'emergency_contact',
        'household_members',
        'household_agrees',
        'landlord_permission',
        'previous_dog_experience',
        'has_other_pets',
        'care_responsibility',
        'travel_care_plan',
        'financial_readiness',
        'adoption_reason',
        'dog_alone_hours',
        'additional_comments',
        'agreement_accepted',
        'status',
        'rejection_reason',
        'provider_notes',
        'submitted_at',
        'client_deleted_at',
        'provider_deleted_at',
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
            'date_of_birth' => 'date:Y-m-d',
            'has_outdoor_space' => 'boolean',
            'household_agrees' => 'boolean',
            'previous_dog_experience' => 'boolean',
            'has_other_pets' => 'boolean',
            'financial_readiness' => 'boolean',
            'agreement_accepted' => 'boolean',
            'submitted_at' => 'datetime',
            'client_deleted_at' => 'datetime',
            'provider_deleted_at' => 'datetime',
        ];
    }

    /**
     * Get formatted application code such as APP-0001.
     */
    public function formattedCode(): string
    {
        return sprintf('APP-%04d', (int) $this->id);
    }

    /**
     * Determine whether this application has a confirmed payment.
     */
    public function isPaid(): bool
    {
        return $this->payment !== null && $this->payment->status === 'paid';
    }

    /**
     * Get the applicant user (client).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * Get the dog applied for.
     */
    public function dog(): BelongsTo
    {
        return $this->belongsTo(Dog::class)->withTrashed();
    }

    /**
     * Get the payment associated with this application.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'adoption_application_id');
    }
}
