<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['code', 'name', 'term'];

    public function projects() { return $this->hasMany(Project::class); }
    public function teams() { return $this->hasMany(Team::class); }
}
