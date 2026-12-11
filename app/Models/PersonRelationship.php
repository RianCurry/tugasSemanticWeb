<?php

namespace App\Models;

use App\Enums\RelationshipType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class PersonRelationship extends Model
{
    use HasFactory;

    protected $fillable = [
        'person_id',
        'related_person_id',
        'relationship_type',
        'valid_from',
        'valid_until',
    ];

    protected function casts(): array
    {
        return [
            'valid_from' => 'date',
            'valid_until' => 'date',
        ];
    }

    public function scopeOfType(Builder $query, RelationshipType|string $type): Builder
    {
        $value = $type instanceof RelationshipType ? $type->value : $type;

        return $query->where('relationship_type', $value);
    }

    public function scopeActive(Builder $query, Carbon|string|null $asOf = null): Builder
    {
        $date = $asOf === null
            ? now()->toDateString()
            : Carbon::parse($asOf)->toDateString();

        return $query
            ->where(function (Builder $query) use ($date): void {
                $query->whereNull('valid_from')->orWhere('valid_from', '<=', $date);
            })
            ->where(function (Builder $query) use ($date): void {
                $query->whereNull('valid_until')->orWhere('valid_until', '>=', $date);
            });
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person_id');
    }

    public function relatedPerson(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'related_person_id');
    }
}
