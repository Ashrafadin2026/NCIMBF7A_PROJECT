<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RubricCriterion extends Model
{
    protected $fillable = ['rubric_id', 'position', 'title', 'excellent', 'good', 'satisfactory', 'poor', 'zero_guidance'];
    public function rubric() { return $this->belongsTo(Rubric::class); }
}
