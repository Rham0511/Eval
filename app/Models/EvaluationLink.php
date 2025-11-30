<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluationLink extends Model
{
    protected $fillable = ['evaluator_id','employee_id','token','status','completed_at'];

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
}
