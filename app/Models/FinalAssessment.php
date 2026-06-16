<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinalAssessment extends Model
{
    protected $fillable = [
        'period_id',
        'assessee_id',
        'branch_id',
        'hrd_score',
        'kepala_cabang_score',
        'kepala_divisi_score',
        'final_score',
        'status',
    ];

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function assessee()
    {
        return $this->belongsTo(User::class, 'assessee_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
