<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentScore extends Model
{
    protected $fillable = ['assessment_id','rubric_criterion_id','score','feedback'];
    public function assessment() { return $this->belongsTo(Assessment::class); }
    public function criterion() { return $this->belongsTo(RubricCriterion::class, 'rubric_criterion_id'); }
}
