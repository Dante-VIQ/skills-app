<?php

use App\Models\User;

test('a child can walk through every step of the onboarding wizard', function () {
    $child = User::factory()->create(['onboarding_completed' => false]);
    $child->assignRole('child');

    // Step 1: avatar.
    $this->actingAs($child)
        ->get(route('child.onboarding.step1'))
        ->assertOk();

    $this->actingAs($child)
        ->postJson(route('child.onboarding.step1.save'), [
            'avatar_type' => 'default',
        ])
        ->assertOk()
        ->assertJson(['success' => true, 'next_url' => route('child.onboarding.step2')]);

    // Step 2: interests. This is the step that was silently broken - the
    // wizard's JS expects {success, next_url} JSON (it fetch()es this
    // endpoint and calls response.json()), but the controller used to
    // return a redirect() to the general dashboard, which made the client
    // throw "Unexpected token '<'" trying to parse the redirected HTML
    // page as JSON, leaving the child stuck on step 2 forever.
    $this->actingAs($child)
        ->postJson(route('child.onboarding.step2.save'), [
            'interests' => ['programming:Python', 'science:Biology', 'art:Drawing'],
        ])
        ->assertOk()
        ->assertJson(['success' => true, 'next_url' => route('child.onboarding.step3')]);

    expect($child->interests()->count())->toBe(3);

    // Step 3: learning goals.
    $this->actingAs($child)
        ->postJson(route('child.onboarding.step3.save'), [
            'goals' => ['finish-5-lessons-a-week'],
        ])
        ->assertOk()
        ->assertJson(['success' => true, 'next_url' => route('child.onboarding.step4')]);

    // Step 4 + completion.
    $this->actingAs($child)
        ->get(route('child.onboarding.step4'))
        ->assertOk();

    $this->actingAs($child)
        ->post(route('child.onboarding.complete'))
        ->assertRedirect(route('child.dashboard'));

    expect($child->fresh()->onboarding_completed)->toBeTrue();
});
