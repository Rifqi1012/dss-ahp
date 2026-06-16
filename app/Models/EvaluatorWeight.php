<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluatorWeight extends Model
{
    protected $fillable = ['target_role', 'evaluator_role', 'weight'];
}
