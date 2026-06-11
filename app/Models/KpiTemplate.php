<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_id',
        'type',
        'copied_from',
        'created_by',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    public function copiedFromTemplate(): BelongsTo
    {
        return $this->belongsTo(KpiTemplate::class, 'copied_from');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function kpiCriteria(): HasMany
    {
        return $this->hasMany(KpiCriteria::class);
    }

    public function ahpComparisons(): HasMany
    {
        return $this->hasMany(AhpComparison::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }
}
