<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_reference',
        'document_type_id',
        'family_id',
        'issued_by_id',
        'issued_region_id',
        'data_source_id',
        'document_number_encrypted',
        'document_number_hash',
        'issue_date',
        'expiry_date',
        'last_updated',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'expiry_date' => 'date',
            'last_updated' => 'datetime',
        ];
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class, 'document_type_id');
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(GovernmentInstitution::class, 'issued_by_id');
    }

    public function issuedRegion(): BelongsTo
    {
        return $this->belongsTo(AdministrativeRegion::class, 'issued_region_id');
    }

    public function dataSource(): BelongsTo
    {
        return $this->belongsTo(DataSource::class);
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(DocumentSubject::class);
    }

    public function persons(): BelongsToMany
    {
        return $this->belongsToMany(Person::class, 'document_subjects')
            ->withPivot('subject_role')
            ->withTimestamps();
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(DocumentStatusHistory::class);
    }

    public function latestStatus(): HasOne
    {
        return $this->hasOne(DocumentStatusHistory::class)->latestOfMany('recorded_at');
    }

    public function semanticResourceMappings(): HasMany
    {
        return $this->hasMany(SemanticResourceMapping::class);
    }
}
