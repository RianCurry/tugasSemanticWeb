<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Family extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_reference',
    ];

    public function memberships(): HasMany
    {
        return $this->hasMany(FamilyMembership::class);
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Person::class, 'family_memberships')
            ->withPivot(['membership_role', 'valid_from', 'valid_until'])
            ->withTimestamps();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function semanticResourceMappings(): HasMany
    {
        return $this->hasMany(SemanticResourceMapping::class);
    }
}
