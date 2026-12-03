<?php

test('every page renders', function (string $url) {
    $this->get($url)->assertOk();
})->with([
    '/',
    '/login',
    '/register',
    '/forgot-password',
    '/dashboard',
    '/dashboard?state=empty',
    '/transactions',
    '/transactions?state=empty',
    '/transactions?state=loading',
    '/transactions?state=error',
    '/income',
    '/expenses',
    '/categories',
    '/budgets',
    '/budgets?state=empty',
    '/reports',
    '/settings',
]);

test('pages ignore malformed query strings instead of crashing', function (string $url) {
    $this->get($url)->assertOk();
})->with([
    '/transactions?search[]=rent',
    '/transactions?category[]=food',
    '/transactions?from[]=2026-10-01&to[]=2026-10-31',
    '/transactions?page[]=2',
    '/reports?range[]=this-month',
]);

test('transactions only accept income or expense as the type filter', function () {
    $this->get('/transactions?type=banana')
        ->assertOk()
        ->assertSee('Monthly salary')
        ->assertSee('Weekly groceries');
});

test('transaction search ignores letter case', function () {
    $this->get('/transactions?search=CAFÉ')
        ->assertOk()
        ->assertSee('Mama Ntilie Café');
});

test('the notification badge counts only unread notifications', function () {
    $this->get('/dashboard')->assertOk()->assertSee('Notifications, 2 unread');
});

test('category delete notes use the right plural', function () {
    $this->get('/categories')
        ->assertOk()
        ->assertSee('Its 1 transaction will be moved', false)
        ->assertDontSee('Its 1 transactions', false)
        ->assertDontSee('Its 0 transactions', false);
});
