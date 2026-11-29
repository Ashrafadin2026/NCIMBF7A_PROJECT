<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['course_id', 'title', 'description'];
    public function course() { return $this->belongsTo(Course::class); }
    public function assessments() { return $this->hasMany(Assessment::class); }
}
