<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AhpComparison extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'kpi_template_id',
        'level',
        'parent_id',
        'item_i_id',
        'item_j_id',
        'saaty_value',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'saaty_value' => 'decimal:3',
            'created_at' => 'datetime',
        ];
    }

    public function kpiTemplate(): BelongsTo
    {
        return $this->belongsTo(KpiTemplate::class);
    }
}
