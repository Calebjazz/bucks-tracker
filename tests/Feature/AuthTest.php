<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

test('a user can register with valid details', function () {
    $response = $this->post('/register', [
        'name' => 'Neema Joseph',
        'email' => 'neema@example.com',
        'password' => 'StrongPass1!',
        'password_confirmation' => 'StrongPass1!',
        'terms' => '1',
    ]);

    $response->assertRedirectToRoute('dashboard');
    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', ['email' => 'neema@example.com']);
});

test('registration validates required fields and password rules', function () {
    $this->post('/register', [])
        ->assertSessionHasErrors(['name', 'email', 'password', 'terms']);

    $this->post('/register', [
        'name' => 'Neema Joseph',
        'email' => 'neema@example.com',
        'password' => 'weak',
        'password_confirmation' => 'different',
        'terms' => '1',
    ])->assertSessionHasErrors(['password']);
});

test('a user cannot register with an existing email', function () {
    User::factory()->create(['email' => 'neema@example.com']);

    $this->post('/register', [
        'name' => 'Neema Joseph',
        'email' => 'neema@example.com',
        'password' => 'StrongPass1!',
        'password_confirmation' => 'StrongPass1!',
        'terms' => '1',
    ])->assertSessionHasErrors(['email']);
});

test('a user can login and logout', function () {
    $user = User::factory()->create(['email' => 'neema@example.com']);

    $this->post('/login', [
        'email' => 'neema@example.com',
        'password' => 'password',
    ])->assertRedirectToRoute('dashboard');

    $this->assertAuthenticatedAs($user);

    $this->post('/logout')
        ->assertRedirectToRoute('login');

    $this->assertGuest();
});

test('login rejects invalid credentials', function () {
    $this->post('/login', [
        'email' => 'unknown@example.com',
        'password' => 'incorrect',
    ])->assertSessionHasErrors(['email']);

    $this->assertGuest();
});

test('a user can request a password reset and reset their password', function () {
    Notification::fake();
    $user = User::factory()->create(['email' => 'neema@example.com']);

    $this->post('/forgot-password', ['email' => $user->email])
        ->assertSessionHas('status');

    Notification::assertSentTo($user, ResetPassword::class);
    $notification = Notification::sent($user, ResetPassword::class)->first();

    $this->post('/reset-password', [
        'token' => $notification->token,
        'email' => $user->email,
        'password' => 'NewStrongPass1!',
        'password_confirmation' => 'NewStrongPass1!',
    ])->assertRedirectToRoute('login');

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'NewStrongPass1!',
    ])->assertRedirectToRoute('dashboard');
});

test('password reset validates the email and strong confirmed password', function () {
    $this->post('/forgot-password', [])
        ->assertSessionHasErrors(['email']);

    $this->post('/reset-password', [
        'token' => 'invalid-token',
        'email' => 'neema@example.com',
        'password' => 'weak',
        'password_confirmation' => 'different',
    ])->assertSessionHasErrors(['password']);
});
