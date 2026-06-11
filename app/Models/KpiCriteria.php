<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiCriteria extends Model
{
    use HasFactory;

    protected $table = 'kpi_criteria';

    public $timestamps = false;

    protected $fillable = [
        'kpi_template_id',
        'name',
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

    public function kpiTemplate(): BelongsTo
    {
        return $this->belongsTo(KpiTemplate::class);
    }

    public function kpiSubcriteria(): HasMany
    {
        return $this->hasMany(KpiSubcriteria::class);
    }
}
