<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiSubcriteria extends Model
{
    use HasFactory;

    protected $table = 'kpi_subcriteria';

    public $timestamps = false;

    protected $fillable = [
        'kpi_criteria_id',
        'name',
        'description',
        'ahp_weight',
        'order_number',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'ahp_weight' => 'decimal:6',
            'created_at' => 'datetime',
        ];
    }

    public function kpiCriteria(): BelongsTo
    {
        return $this->belongsTo(KpiCriteria::class);
    }

    public function assessmentDetails(): HasMany
    {
        return $this->hasMany(AssessmentDetail::class);
    }
}
