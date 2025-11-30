<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    // Explicitly set table because Laravel would pluralize 'Criteria' to 'criterias'
    protected $table = 'criteria';
    protected $fillable = [
        'name', 'weight', 'evaluation_type', 'description', 'scale_options'
    ];

    protected $casts = [
        'scale_options' => 'array',
    ];

    public function results()
{
    return $this->hasMany(EvaluationResult::class);
}

}
