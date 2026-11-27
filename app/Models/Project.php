<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $guarded = [];

    protected $casts = [
        'candidate_businesses' => 'array',
        'verified_facts'       => 'array',
        'sections'             => 'array',
        'photos'               => 'array',
    ];

    public function sources()   { return $this->hasMany(ProjectSource::class); }
    public function conflicts() { return $this->hasMany(ProjectConflict::class); }
}