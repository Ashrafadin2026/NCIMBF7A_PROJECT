<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['course_id', 'name'];
    public function course() { return $this->belongsTo(Course::class); }
    public function members() { return $this->hasMany(TeamMember::class); }
    public function users() { return $this->belongsToMany(User::class, 'team_members'); }
    public function assessments() { return $this->hasMany(Assessment::class); }
}
