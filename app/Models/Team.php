<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * A plain grouping of users (e.g. a family or organization). This does not
 * affect Spatie role/permission scoping: roles (child, parent, tutor,
 * master) remain global per-user, as they are today. Membership here is
 * purely organizational.
 */
class Team extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'user_id', 'personal_team'];

    protected $casts = [
        'personal_team' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Team $team): void {
            if (empty($team->slug)) {
                $team->slug = Str::slug($team->name).'-'.Str::lower(Str::random(6));
            }
        });
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Members of the team, including the owner if they were also added
     * to the team_user pivot. The pivot `role` column is a free-form team
     * role (e.g. "owner", "member") and is unrelated to Spatie roles.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'team_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(TeamInvitation::class);
    }

    public function hasUser(User $user): bool
    {
        return $this->owner->is($user) || $this->users()->whereKey($user->id)->exists();
    }
}
