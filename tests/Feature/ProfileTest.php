<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('profile.edit'));

    $response
        ->assertOk()
        ->assertViewIs('profile.edit')
        ->assertSee($user->email);
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->patch(route('profile.update'), [
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane@example.com',
        'username' => 'janedoe',
    ]);

    $response->assertRedirect(route('profile.edit'));

    $user->refresh();

    expect($user->first_name)->toBe('Jane')
        ->and($user->last_name)->toBe('Doe')
        ->and($user->email)->toBe('jane@example.com')
        ->and($user->username)->toBe('janedoe');
});

test('profile update requires a unique email and username', function () {
    $other = User::factory()->create(['email' => 'taken@example.com', 'username' => 'taken']);
    $user = User::factory()->create();

    $response = $this->actingAs($user)->patch(route('profile.update'), [
        'first_name' => $user->first_name,
        'last_name' => $user->last_name,
        'email' => 'taken@example.com',
        'username' => 'taken',
    ]);

    $response->assertSessionHasErrors(['email', 'username']);
});

test('password can be updated', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->put(route('profile.password.update'), [
        'current_password' => 'password',
        'password' => 'New-Password-123',
        'password_confirmation' => 'New-Password-123',
    ]);

    $response->assertSessionHasNoErrors();

    expect(Hash::check('New-Password-123', $user->fresh()->password))->toBeTrue();
});

test('current password must be correct to update password', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->put(route('profile.password.update'), [
        'current_password' => 'wrong-password',
        'password' => 'New-Password-123',
        'password_confirmation' => 'New-Password-123',
    ]);

    $response->assertSessionHasErrors('current_password');

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});
