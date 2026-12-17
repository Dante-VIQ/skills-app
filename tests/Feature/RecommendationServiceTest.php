<?php

use App\Models\ContentCategory;
use App\Models\LearningResource;
use App\Models\Skill;
use App\Models\User;
use App\Models\UserInteraction;
use App\Models\UserSkill;
use App\Services\RecommendationService;

test('user interactions are mapped onto the model input using the real interaction columns', function () {
    $user = User::factory()->create();
    $category = ContentCategory::factory()->create();
    $resource = LearningResource::factory()->create([
        'content_category_id' => $category->id,
        'difficulty_level' => 'Intermediate',
        'tags' => ['python', 'loops'],
    ]);

    $interaction = UserInteraction::factory()->create([
        'user_id' => $user->id,
        'learning_resource_id' => $resource->id,
        'interaction_type' => 'watch_progress',
        'watch_duration' => 245,
        'watch_percentage' => 60,
        'rating' => 4,
        'completed' => false,
    ]);

    $service = new RecommendationService;
    $method = new ReflectionMethod($service, 'getUserInteractionsForModel');
    $method->setAccessible(true);

    $mapped = $method->invoke($service, $user->id);

    expect($mapped)->toHaveCount(1);

    $row = $mapped[0];

    expect($row['content_id'])->toBe($resource->id)
        ->and($row['type'])->toBe('watch_progress')
        ->and($row['duration'])->toBe($interaction->watch_duration)
        ->and($row['progress'])->toBe($interaction->watch_percentage)
        ->and($row['rating'])->toBe(4)
        ->and($row['completed'])->toBeFalse()
        ->and($row['content_metadata']['category'])->toBe($category->id)
        ->and($row['content_metadata']['tags'])->toBe(['python', 'loops'])
        ->and($row['content_metadata']['difficulty'])->toBe('Intermediate');
});

test('personalized feed falls back to published popular content when the ML process is unavailable', function () {
    $user = User::factory()->create();
    $category = ContentCategory::factory()->create();

    LearningResource::factory()->create([
        'content_category_id' => $category->id,
        'is_published' => true,
        'points' => 100,
    ]);

    $service = new RecommendationService;

    $results = $service->getPersonalizedFeed($user, 5);

    expect($results)->toBeArray()
        ->and($results)->not->toBeEmpty()
        ->and($results[0]['category'])->toBe($category->name)
        ->and($results[0]['recommendation_type'])->toBe('fallback_popular');
});

test('fallback recommendations are ranked by the user\'s skill gaps ahead of plain popularity', function () {
    $user = User::factory()->create();
    $category = ContentCategory::factory()->create();

    $gapSkill = Skill::factory()->create();
    UserSkill::create([
        'user_id' => $user->id,
        'skill_id' => $gapSkill->id,
        'progress' => 20,
        'level' => 'beginner',
    ]);

    $gapResource = LearningResource::factory()->create([
        'content_category_id' => $category->id,
        'is_published' => true,
        'points' => 10, // deliberately lower than the popular resource
    ]);
    $gapResource->skills()->attach($gapSkill->id);

    $popularResource = LearningResource::factory()->create([
        'content_category_id' => $category->id,
        'is_published' => true,
        'points' => 1000,
    ]);

    $service = new RecommendationService;

    $results = $service->getPersonalizedFeed($user, 5);

    expect($results[0]['id'])->toBe($gapResource->id)
        ->and($results[0]['recommendation_type'])->toBe('fallback_skill_gap')
        ->and(collect($results)->firstWhere('id', $popularResource->id)['recommendation_type'])->toBe('fallback_popular');
});
