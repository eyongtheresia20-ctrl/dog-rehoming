<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'breed',
        'age',
        'gender',
        'date_of_birth',
        'size',
        'color',
        'weight',
        'category',
        'city',
        'country',
        'address',
        'latitude',
        'longitude',
        'image',
        'photos',
        'video_url',
        'description',
        'status',
        'adoption_fee',
        'provider_name',
        'provider_type',
        'vaccinated',
        'dewormed',
        'microchipped',
        'neutered',
        'medical_conditions',
    ];

    /**
     * Get the provider (user) who listed the dog.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get formatted dog code such as DOG-0145.
     */
    public function formattedCode(): string
    {
        return sprintf('DOG-%04d', (int) $this->id);
    }

    /**
     * Get the adoption applications for this dog.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(AdoptionApplication::class);
    }

    /**
     * Get the payments associated with this dog.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Limit the query to dogs that can still be adopted.
     */
    #[Scope]
    protected function available(Builder $query): Builder
    {
        return $query->where('status', 'available');
    }

    /**
     * Match a visitor search against the stored dog, breed, city, and provider.
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $like = '%'.mb_strtolower(addcslashes($term, '%_\\')).'%';

        return $query->where(function (Builder $query) use ($like): void {
            $query->whereRaw('LOWER(name) LIKE ?', [$like])
                ->orWhereRaw('LOWER(breed) LIKE ?', [$like])
                ->orWhereRaw('LOWER(city) LIKE ?', [$like])
                ->orWhereRaw('LOWER(COALESCE(country, \'\')) LIKE ?', [$like])
                ->orWhereRaw('LOWER(COALESCE(provider_name, \'\')) LIKE ?', [$like])
                ->orWhereRaw('LOWER(COALESCE(description, \'\')) LIKE ?', [$like]);
        });
    }

    /**
     * Limit the query to one age group. Unknown values show every group.
     */
    #[Scope]
    protected function inCategory(Builder $query, ?string $category): Builder
    {
        if (! in_array($category, ['puppy', 'young', 'adult'], true)) {
            return $query;
        }

        return $query->where('category', $category);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'date_of_birth' => 'date:Y-m-d',
            'vaccinated' => 'boolean',
            'dewormed' => 'boolean',
            'microchipped' => 'boolean',
            'neutered' => 'boolean',
            'adoption_fee' => 'integer',
            'photos' => 'array',
        ];
    }
}
