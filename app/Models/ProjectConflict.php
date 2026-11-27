<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectConflict extends Model
{
    protected $guarded = [];

    protected $casts = [
        'options'     => 'array',
        'is_resolved' => 'boolean',
    ];
}