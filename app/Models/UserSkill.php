<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class UserSkill extends Pivot
{
    protected $table = 'user_skills';

    protected $fillable = [
        'user_id',
        'skill_id',
        'progress',
        'modules_completed',
        'total_modules',
        'level',
        'last_practiced_at',
        'milestones',
    ];

    protected function casts(): array
    {
        return [
            'progress' => 'float',
            'modules_completed' => 'integer',
            'total_modules' => 'integer',
            'last_practiced_at' => 'datetime',
            'milestones' => 'array',
        ];
    }
}
