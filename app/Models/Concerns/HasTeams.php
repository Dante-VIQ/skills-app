<?php

namespace App\Models\Concerns;

use App\Models\Team;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * In-house replacement for the mnobre/laravel-teams package's HasTeams
 * trait. Teams here are plain groupings of users (e.g. a family or
 * organization) and are deliberately independent of Spatie's role/
 * permission system: a user's role (child, parent, tutor, master) stays
 * global and is not scoped per team.
 */
trait HasTeams
{
    /**
     * Teams this user owns.
     */
    public function ownedTeams(): HasMany
    {
        return $this->hasMany(Team::class, 'user_id');
    }

    /**
     * Teams this user belongs to as a member (not necessarily the owner).
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * All teams this user can access: owned or joined.
     *
     * @return \Illuminate\Support\Collection<int, Team>
     */
    public function allTeams()
    {
        return $this->ownedTeams->merge($this->teams);
    }

    public function currentTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'current_team_id');
    }

    public function belongsToTeam(Team $team): bool
    {
        return $team->hasUser($this);
    }

    public function switchTeam(Team $team): bool
    {
        if (! $this->belongsToTeam($team)) {
            return false;
        }

        $this->forceFill(['current_team_id' => $team->id])->save();

        return true;
    }
}
