<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('the settings page shows the signed in user details', function () {
    $user = User::factory()->create([
        'name' => 'Asha Mwangi',
        'email' => 'asha@example.com',
        'currency' => 'KES',
    ]);

    $this->actingAs($user)
        ->get(route('settings'))
        ->assertOk()
        ->assertSee('Asha Mwangi')
        ->assertSee('asha@example.com')
        ->assertSee('<option value="KES" selected', false);
});

test('a user can update their profile', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('settings.profile'), [
            'name' => 'New Name',
            'email' => 'new@example.com',
        ])
        ->assertRedirectToRoute('settings')
        ->assertSessionHas('status', 'Profile updated.');

    expect($user->fresh())
        ->name->toBe('New Name')
        ->email->toBe('new@example.com')
        ->email_verified_at->toBeNull();
});

test('a user keeps their verification when the email is unchanged', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('settings.profile'), [
            'name' => 'New Name',
            'email' => $user->email,
        ])
        ->assertSessionHasNoErrors();

    expect($user->fresh()->email_verified_at)->not->toBeNull();
});

test('a user cannot take an email that belongs to another account', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $this->actingAs($user)
        ->from(route('settings'))
        ->put(route('settings.profile'), [
            'name' => $user->name,
            'email' => $otherUser->email,
        ])
        ->assertRedirectToRoute('settings')
        ->assertSessionHasErrors('email');

    expect($user->fresh()->email)->not->toBe($otherUser->email);
});

test('a user can update their preferences', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('settings.preferences'), [
            'currency' => 'USD',
            'week_start' => 'sunday',
        ])
        ->assertRedirectToRoute('settings')
        ->assertSessionHas('status', 'Preferences updated.');

    expect($user->fresh())
        ->currency->toBe('USD')
        ->week_start->toBe('sunday');
});

test('preferences only accept supported values', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('settings.preferences'), [
            'currency' => 'XYZ',
            'week_start' => 'friday',
        ])
        ->assertSessionHasErrors(['currency', 'week_start']);

    expect($user->fresh())
        ->currency->toBe('TZS')
        ->week_start->toBe('monday');
});

test('a user can change their password with the current one', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('settings.password'), [
            'current_password' => 'password',
            'password' => 'N3w-Secret!',
            'password_confirmation' => 'N3w-Secret!',
        ])
        ->assertRedirectToRoute('settings')
        ->assertSessionHas('status', 'Password updated.');

    expect(Hash::check('N3w-Secret!', $user->fresh()->password))->toBeTrue();
});

test('a user cannot change their password without the correct current one', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('settings.password'), [
            'current_password' => 'wrong-password',
            'password' => 'N3w-Secret!',
            'password_confirmation' => 'N3w-Secret!',
        ])
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

test('settings updates require sign in', function (string $routeName) {
    $this->put(route($routeName))->assertRedirectToRoute('login');
})->with([
    'settings.profile',
    'settings.preferences',
    'settings.password',
]);
