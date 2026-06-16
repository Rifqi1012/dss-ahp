<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_id',
        'assessor_id',
        'assessee_id',
        'branch_id',
        'kpi_template_id',
        'assessment_role',
        'total_score',
        'status',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'total_score' => 'decimal:4',
            'submitted_at' => 'datetime',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessor_id');
    }

    public function assessee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessee_id');
    }

    public function kpiTemplate(): BelongsTo
    {
        return $this->belongsTo(KpiTemplate::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(AssessmentDetail::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
