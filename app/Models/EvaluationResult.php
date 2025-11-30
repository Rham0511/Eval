<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluationResult extends Model
{
    public function evaluation()
{
    return $this->belongsTo(Evaluation::class);
}

public function criteria()
{
    return $this->belongsTo(Criteria::class);
}

}
