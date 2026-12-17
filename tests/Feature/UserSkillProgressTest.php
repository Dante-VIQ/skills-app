<?php

use App\Models\ContentCategory;
use App\Models\LearningResource;
use App\Models\Skill;
use App\Models\User;
use App\Models\UserInteraction;
use App\Models\UserSkill;

test('completing an interaction updates the linked skill progress proportionally', function () {
    $user = User::factory()->create();
    $category = ContentCategory::factory()->create();
    $skill = Skill::factory()->create();

    // Four resources contribute to this skill; the user will complete one.
    $resources = LearningResource::factory()->count(4)->create([
        'content_category_id' => $category->id,
    ]);

    foreach ($resources as $resource) {
        $resource->skills()->attach($skill->id);
    }

    UserInteraction::factory()->create([
        'user_id' => $user->id,
        'learning_resource_id' => $resources->first()->id,
        'interaction_type' => 'watch_complete',
        'completed' => true,
    ]);

    $userSkill = UserSkill::where('user_id', $user->id)->where('skill_id', $skill->id)->first();

    expect($userSkill)->not->toBeNull()
        ->and($userSkill->modules_completed)->toBe(1)
        ->and($userSkill->total_modules)->toBe(4)
        ->and($userSkill->progress)->toBe(25.0)
        ->and($userSkill->level)->toBe('beginner');
});

test('completing enough linked resources advances the skill level', function () {
    $user = User::factory()->create();
    $skill = Skill::factory()->create();

    $resources = LearningResource::factory()->count(3)->create();

    foreach ($resources as $resource) {
        $resource->skills()->attach($skill->id);
    }

    foreach ($resources as $resource) {
        UserInteraction::factory()->create([
            'user_id' => $user->id,
            'learning_resource_id' => $resource->id,
            'interaction_type' => 'watch_complete',
            'completed' => true,
        ]);
    }

    $userSkill = UserSkill::where('user_id', $user->id)->where('skill_id', $skill->id)->first();

    expect($userSkill->modules_completed)->toBe(3)
        ->and($userSkill->total_modules)->toBe(3)
        ->and($userSkill->progress)->toBe(100.0)
        ->and($userSkill->level)->toBe('expert');
});

test('an incomplete interaction does not touch skill progress', function () {
    $user = User::factory()->create();
    $skill = Skill::factory()->create();
    $resource = LearningResource::factory()->create();
    $resource->skills()->attach($skill->id);

    UserInteraction::factory()->create([
        'user_id' => $user->id,
        'learning_resource_id' => $resource->id,
        'interaction_type' => 'watch_progress',
        'completed' => false,
    ]);

    expect(UserSkill::where('user_id', $user->id)->where('skill_id', $skill->id)->exists())->toBeFalse();
});
