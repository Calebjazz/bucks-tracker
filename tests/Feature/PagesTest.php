<?php

use App\Models\User;

test('public and authentication pages render', function (string $url) {
    $this->get($url)->assertOk();
})->with([
    '/',
    '/login',
    '/register',
    '/forgot-password',
]);

test('authenticated pages require sign in', function (string $url) {
    $this->get($url)->assertRedirectToRoute('login');
})->with([
    '/dashboard',
    '/transactions',
    '/income',
    '/expenses',
    '/categories',
    '/budgets',
    '/reports',
    '/settings',
]);

test('pages ignore malformed query strings instead of crashing', function (string $url) {
    $this->actingAs(User::factory()->make());

    $this->get($url)->assertOk();
})->with([
    '/transactions?search[]=rent',
    '/transactions?category[]=food',
    '/transactions?from[]=2026-10-01&to[]=2026-10-31',
    '/transactions?page[]=2',
    '/reports?range[]=this-month',
]);

test('transactions only accept income or expense as the type filter', function () {
    $this->actingAs(User::factory()->make());

    $this->get('/transactions?type=banana')
        ->assertOk()
        ->assertSee('Transactions')
        ->assertSee('No transactions yet');
});

test('transaction pages do not show sample transactions', function () {
    $this->actingAs(User::factory()->make());

    $this->get('/transactions')
        ->assertOk()
        ->assertSee('No transactions yet')
        ->assertDontSee('Mama Ntilie Café');
});

test('the dashboard does not show sample notifications', function () {
    $this->actingAs(User::factory()->make());

    $this->get('/dashboard')
        ->assertOk()
        ->assertSee('No notifications.')
        ->assertDontSee('2 unread');
});

test('categories show empty states without sample categories', function () {
    $this->actingAs(User::factory()->make());

    $this->get('/categories')
        ->assertOk()
        ->assertSee('No expense categories yet')
        ->assertSee('No income categories yet')
        ->assertDontSee('Rent & Housing');
});
