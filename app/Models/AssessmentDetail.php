<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentDetail extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'assessment_id',
        'kpi_subcriteria_id',
        'score',
        'weighted_score',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'weighted_score' => 'decimal:6',
            'created_at' => 'datetime',
        ];
    }

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    public function kpiSubcriteria(): BelongsTo
    {
        return $this->belongsTo(KpiSubcriteria::class);
    }
}
