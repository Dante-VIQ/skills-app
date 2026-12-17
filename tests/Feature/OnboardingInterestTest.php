<?php

use App\Models\User;
use App\Models\UserInterest;

it('renders the interests onboarding page with the enabling script', function () {
    $user = User::factory()->create();
    $user->assignRole('child');

    $this->actingAs($user)
        ->get(route('onboarding.interests'))
        ->assertOk()
        ->assertSeeHtml('id="submitBtn"')
        ->assertSeeHtml('updateButtonState()');
});

it('is reachable by any role, not just children', function () {
    // UniversalLearningController::index() redirects ANY user without
    // UserInterest rows to this page, regardless of role, so it must not be
    // gated to role:child (it previously was, via Child\OnboardingController).
    $parent = User::factory()->create();
    $parent->assignRole('parent');

    $this->actingAs($parent)
        ->get(route('onboarding.interests'))
        ->assertOk();
});

it('lets a non-child user save interests and redirects to their dashboard', function () {
    $parent = User::factory()->create();
    $parent->assignRole('parent');

    $response = $this->actingAs($parent)->post(route('onboarding.interests.save'), [
        'interests' => ['programming:Python', 'science:Biology', 'art:Drawing'],
    ]);

    $response->assertRedirect(route('dashboard'));

    expect(UserInterest::where('user_id', $parent->id)->count())->toBe(3);
});
