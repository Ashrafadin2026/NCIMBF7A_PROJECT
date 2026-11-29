<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    protected $fillable = ['course_id','project_id','team_id','rubric_id','instructor_id','published_by','status','rubric_snapshot','overall_comment','published_at'];
    protected function casts(): array
    {
        return ['rubric_snapshot' => 'array', 'published_at' => 'datetime'];
    }
    public function course() { return $this->belongsTo(Course::class); }
    public function project() { return $this->belongsTo(Project::class); }
    public function team() { return $this->belongsTo(Team::class); }
    public function rubric() { return $this->belongsTo(Rubric::class); }
    public function instructor() { return $this->belongsTo(User::class, 'instructor_id'); }
    public function scores() { return $this->hasMany(AssessmentScore::class); }
    public function events() { return $this->hasMany(AssessmentEvent::class); }
    public function total(): int { return (int) $this->scores()->sum('score'); }
}
