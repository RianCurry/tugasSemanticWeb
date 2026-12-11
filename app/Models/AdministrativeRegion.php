<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdministrativeRegion extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_region_id',
        'region_code',
        'region_name',
        'region_type',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_region_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_region_id');
    }

    public function bornPersons(): HasMany
    {
        return $this->hasMany(Person::class, 'birth_region_id');
    }

    public function institutions(): HasMany
    {
        return $this->hasMany(GovernmentInstitution::class, 'region_id');
    }
}
