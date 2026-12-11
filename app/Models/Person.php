<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Person extends Model
{
    use HasFactory;

    protected $table = 'persons';

    protected $fillable = [
        'person_reference',
        'full_name',
        'birth_date',
        'gender_code',
        'birth_region_id',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    public function identities(): HasMany
    {
        return $this->hasMany(Identity::class);
    }

    public function birthRegion(): BelongsTo
    {
        return $this->belongsTo(AdministrativeRegion::class, 'birth_region_id');
    }

    public function familyMemberships(): HasMany
    {
        return $this->hasMany(FamilyMembership::class);
    }

    public function families(): BelongsToMany
    {
        return $this->belongsToMany(Family::class, 'family_memberships')
            ->withPivot(['membership_role', 'valid_from', 'valid_until'])
            ->withTimestamps();
    }

    public function relationships(): HasMany
    {
        return $this->hasMany(PersonRelationship::class, 'person_id');
    }

    public function relatedToRelationships(): HasMany
    {
        return $this->hasMany(PersonRelationship::class, 'related_person_id');
    }

    public function motherRelationship(): HasOne
    {
        return $this->hasOne(PersonRelationship::class, 'person_id')
            ->where('relationship_type', 'MOTHER');
    }

    public function activeMotherRelationship(): HasOne
    {
        return $this->motherRelationship()->whereNull('valid_until');
    }

    public function fatherRelationship(): HasOne
    {
        return $this->hasOne(PersonRelationship::class, 'person_id')
            ->where('relationship_type', 'FATHER');
    }

    public function activeFatherRelationship(): HasOne
    {
        return $this->fatherRelationship()->whereNull('valid_until');
    }

    public function documentSubjects(): HasMany
    {
        return $this->hasMany(DocumentSubject::class);
    }

    public function documents(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'document_subjects')
            ->withPivot('subject_role')
            ->withTimestamps();
    }

    public function semanticResourceMappings(): HasMany
    {
        return $this->hasMany(SemanticResourceMapping::class);
    }
}
