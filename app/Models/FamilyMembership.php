<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class FamilyMembership extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_id',
        'person_id',
        'membership_role',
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

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }
}
