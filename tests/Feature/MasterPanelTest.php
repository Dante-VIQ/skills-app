<?php

use App\Mail\TutorInvitationEmail;
use App\Models\ContentCategory;
use App\Models\ContentModule;
use App\Models\SocialImpactProject;
use App\Models\TutorInvitation;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

function masterUser(): User
{
    $master = User::factory()->create(['is_active' => true]);
    $master->assignRole('master');

    return $master;
}

test('the master dashboard renders', function () {
    $this->actingAs(masterUser())
        ->get(route('master.dashboard'))
        ->assertOk()
        ->assertSee('Platform Overview');
});

test('the dashboard counts active social impact projects correctly', function () {
    // social_impact_projects has no "status" column - it only has is_active.
    // On MySQL (production), filtering by the non-existent "status" column
    // throws SQLSTATE[42S22]; SQLite silently returns zero rows instead,
    // which is why this needs an assertion on real data rather than just
    // "the page renders" to actually catch a regression here.
    //
    // $fillable on SocialImpactProject doesn't match the real schema either
    // (a separate, pre-existing issue), so forceCreate is used here.
    SocialImpactProject::forceCreate([
        'name' => 'Nairobi Community Library',
        'type' => 'library',
        'description' => 'A community library.',
        'location' => 'Nairobi',
        'target_amount' => 5000,
        'is_active' => true,
    ]);

    SocialImpactProject::forceCreate([
        'name' => 'Closed Project',
        'type' => 'school',
        'description' => 'No longer active.',
        'location' => 'Mombasa',
        'target_amount' => 5000,
        'is_active' => false,
    ]);

    $this->actingAs(masterUser())
        ->get(route('master.dashboard'))
        ->assertOk()
        ->assertViewHas('stats', fn ($stats) => $stats['active_projects'] === 1);
});

test('master can view and create users', function () {
    $this->actingAs(masterUser())
        ->get(route('master.users.index'))
        ->assertOk();

    $this->actingAs(masterUser())
        ->get(route('master.users.create'))
        ->assertOk();

    $response = $this->actingAs(masterUser())->post(route('master.users.store'), [
        'first_name' => 'Tam',
        'last_name' => 'Tutor',
        'email' => 'tam.tutor@example.com',
        'username' => 'tamtutor',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'tutor',
    ]);

    $response->assertRedirect();
    expect(User::where('email', 'tam.tutor@example.com')->exists())->toBeTrue();
});

test('master can view content, categories, and create a module', function () {
    $category = ContentCategory::create([
        'name' => 'Science',
        'color' => '#6366f1',
    ]);

    ContentModule::create([
        'title' => 'Intro to Biology',
        'slug' => 'intro-to-biology',
        'description' => 'A beginner module.',
        'content_category_id' => $category->id,
        'content_type' => 'article',
        'difficulty' => 'beginner',
        'is_active' => true,
    ]);

    // This is the route that used to throw a fatal error because the
    // controller called ContentCategory::withCount('contentModules'),
    // but the real relation on ContentCategory is named modules().
    $this->actingAs(masterUser())
        ->get(route('master.content.index'))
        ->assertOk()
        ->assertSee('Intro to Biology')
        ->assertSee('1 modules');

    $this->actingAs(masterUser())
        ->get(route('master.content.categories'))
        ->assertOk()
        ->assertSee('Science');

    $this->actingAs(masterUser())
        ->get(route('master.content.modules.create'))
        ->assertOk();
});

test('master can create a new content category', function () {
    $response = $this->actingAs(masterUser())->post(route('master.content.categories.store'), [
        'name' => 'Mathematics',
        'color' => '#10b981',
    ]);

    $response->assertRedirect();
    expect(ContentCategory::where('name', 'Mathematics')->exists())->toBeTrue();
});

test('master can view, create, and have invitations emailed', function () {
    Mail::fake();

    $this->actingAs(masterUser())
        ->get(route('master.invitations.index'))
        ->assertOk();

    $this->actingAs(masterUser())
        ->get(route('master.invitations.create'))
        ->assertOk();

    // This is the route that used to throw a fatal TypeError, because
    // addDays() was given the raw string request value instead of an int.
    $response = $this->actingAs(masterUser())->post(route('master.invitations.store'), [
        'name' => 'Tina Tutor',
        'email' => 'tina.tutor@example.com',
        'expires_in_days' => '30',
    ]);

    $response->assertRedirect(route('master.invitations.index'));
    $response->assertSessionHas('invitation_code');

    $invitation = TutorInvitation::where('email', 'tina.tutor@example.com')->first();
    expect($invitation)->not->toBeNull();
    expect($invitation->expires_at)->not->toBeNull();

    Mail::assertSent(TutorInvitationEmail::class);
});

test('master can delete a pending invitation', function () {
    $invitation = TutorInvitation::create([
        'code' => TutorInvitation::generateCode(),
        'email' => 'pending@example.com',
        'created_by' => masterUser()->id,
        'expires_at' => now()->addMonth(),
    ]);

    $this->actingAs(masterUser())
        ->delete(route('master.invitations.destroy', $invitation))
        ->assertRedirect();

    expect(TutorInvitation::find($invitation->id))->toBeNull();
});

test('the activity logger records who did what to whom', function () {
    $master = masterUser();

    $log = activity()->causedBy($master)->performedOn($master)->log('did a thing');

    expect($log->causer_id)->toBe($master->id);
    expect($log->subject_id)->toBe($master->id);
    expect($log->description)->toBe('did a thing');
});

test('a parent sees their own invite code on their dashboard', function () {
    $parent = User::factory()->create(['parent_code' => 'ABC12345']);
    $parent->assignRole('parent');

    $this->actingAs($parent)
        ->get(route('parent.dashboard'))
        ->assertOk()
        ->assertSee('ABC12345');
});
