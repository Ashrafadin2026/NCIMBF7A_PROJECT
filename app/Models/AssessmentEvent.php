<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentEvent extends Model
{
    protected $fillable = ['assessment_id','actor_id','action','before','after'];
    protected function casts(): array { return ['before' => 'array', 'after' => 'array']; }
}
