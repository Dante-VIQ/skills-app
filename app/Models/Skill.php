<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'key', 'slug', 'description'];

    protected static function booted(): void
    {
        static::creating(function ($skill) {
            if (empty($skill->key)) {
                $skill->key = Str::slug($skill->name, '_');
            }
            if (empty($skill->slug)) {
                $skill->slug = Str::slug($skill->name);
            }
        });
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_skills')
            ->withPivot(['progress', 'modules_completed', 'total_modules', 'level', 'last_practiced_at', 'milestones'])
            ->withTimestamps();
    }

    /**
     * Get the learning resources that contribute progress toward this skill.
     */
    public function learningResources()
    {
        return $this->belongsToMany(LearningResource::class, 'learning_resource_skills')
            ->withPivot('weight')
            ->withTimestamps();
    }
}
