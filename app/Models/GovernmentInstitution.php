<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GovernmentInstitution extends Model
{
    use HasFactory;

    protected $fillable = [
        'institution_code',
        'institution_name',
        'region_id',
    ];

    public function region(): BelongsTo
    {
        return $this->belongsTo(AdministrativeRegion::class, 'region_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'issued_by_id');
    }
}
