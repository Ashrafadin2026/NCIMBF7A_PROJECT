<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rubric extends Model
{
    protected $fillable = ['name', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function criteria() { return $this->hasMany(RubricCriterion::class)->orderBy('position'); }
}
