<?php

use App\Models\Team;
use App\Models\User;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::firstOrCreate(['name' => 'parent', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'child', 'guard_name' => 'web']);
});

it('lets a user own a team and add members, independent of Spatie roles', function () {
    $owner = User::factory()->create();
    $owner->assignRole('parent');

    $member = User::factory()->create();
    $member->assignRole('child');

    $team = Team::factory()->create(['user_id' => $owner->id]);
    $team->users()->attach($member->id, ['role' => 'member']);

    expect($owner->ownedTeams)->toHaveCount(1)
        ->and($owner->ownedTeams->first()->is($team))->toBeTrue()
        ->and($team->hasUser($member))->toBeTrue()
        ->and($member->teams)->toHaveCount(1);

    // Team membership never touches Spatie roles: both users keep their
    // own global role regardless of team membership or team-pivot role.
    expect($owner->hasRole('parent'))->toBeTrue()
        ->and($member->hasRole('child'))->toBeTrue()
        ->and($member->hasRole('parent'))->toBeFalse();
});

it('lets a user switch their current team only if they belong to it', function () {
    $user = User::factory()->create();
    $user->assignRole('parent');

    // Owning a team is enough to belong to it, even without a team_user row.
    $ownTeam = Team::factory()->create(['user_id' => $user->id]);
    $otherTeam = Team::factory()->create();

    expect($user->belongsToTeam($ownTeam))->toBeTrue()
        ->and($user->belongsToTeam($otherTeam))->toBeFalse();

    expect($user->switchTeam($otherTeam))->toBeFalse()
        ->and($user->fresh()->current_team_id)->toBeNull();

    expect($user->switchTeam($ownTeam))->toBeTrue()
        ->and($user->fresh()->current_team_id)->toBe($ownTeam->id);
});
