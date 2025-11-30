<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $casts = [
        'criteria_responses' => 'array',
        'start_stop_continue' => 'array',
        'goals_achieved' => 'array',
    ];

    public function evaluator()
{
    return $this->belongsTo(User::class, 'evaluator_id');
}

public function employee()
{
    return $this->belongsTo(User::class, 'employee_id');
}

public function results()
{
    return $this->hasMany(EvaluationResult::class);
}

}
