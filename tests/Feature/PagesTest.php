<?php

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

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

test('the dashboard controller provides user financial data', function () {
    $user = User::factory()->create();
    $category = Category::factory()->for($user)->create([
        'name' => 'Groceries',
        'color' => '#16A34A',
    ]);
    Transaction::factory()->for($user)->create([
        'category_id' => $category->id,
        'type' => 'expense',
        'amount' => 125000,
        'description' => 'Weekly groceries',
    ]);
    Transaction::factory()->for($user)->income()->create([
        'category_id' => null,
        'amount' => 300000,
        'description' => 'Salary',
    ]);

    $this->actingAs($user);

    $this->get('/dashboard')
        ->assertOk()
        ->assertViewHas('balance', 175000.0)
        ->assertViewHas('income', 300000.0)
        ->assertViewHas('expenses', 125000.0)
        ->assertSee('Weekly groceries')
        ->assertSee('Groceries');
});

test('the dashboard controller isolates financial data between users', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $category = Category::factory()->for($otherUser)->create();

    Transaction::factory()->for($otherUser)->create([
        'category_id' => $category->id,
        'amount' => 999999,
    ]);

    $this->actingAs($user);

    $this->get('/dashboard')
        ->assertOk()
        ->assertViewHas('balance', 0)
        ->assertViewHas('income', 0)
        ->assertViewHas('expenses', 0);
});

test('categories show empty states without sample categories', function () {
    $this->actingAs(User::factory()->make());

    $this->get('/categories')
        ->assertOk()
        ->assertSee('No expense categories yet')
        ->assertSee('No income categories yet')
        ->assertDontSee('Rent & Housing');
});

test('a user can create, update, and delete categories', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->post('/categories', [
        'name' => 'Groceries',
        'type' => 'expense',
        'icon' => 'shopping-cart',
        'color' => '#16A34A',
    ])->assertRedirect('/categories');

    $category = Category::where('user_id', $user->id)->first();

    expect($category)
        ->name->toBe('Groceries')
        ->slug->toBe('groceries')
        ->type->toBe('expense');

    $this->put("/categories/{$category->id}", [
        'name' => 'Food',
        'type' => 'expense',
        'icon' => 'utensils',
        'color' => '#EA580C',
    ])->assertRedirect('/categories');

    expect($category->fresh())
        ->name->toBe('Food')
        ->slug->toBe('food')
        ->icon->toBe('utensils');

    $this->delete("/categories/{$category->id}")
        ->assertRedirect('/categories');

    expect(Category::whereKey($category->id)->exists())->toBeFalse();
});

test('category names generate unique slugs for the user', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Category::factory()->create([
        'user_id' => $user->id,
        'name' => 'Groceries',
        'slug' => 'groceries',
    ]);

    $this->post('/categories', [
        'name' => 'Groceries',
        'type' => 'expense',
        'icon' => 'shopping-cart',
        'color' => '#16A34A',
    ])->assertRedirect('/categories');

    expect(Category::where('user_id', $user->id)->pluck('slug')->all())
        ->toContain('groceries')
        ->toContain('groceries-2');
});

test('a user cannot modify another users categories', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $category = Category::factory()->create(['user_id' => $owner->id]);

    $this->actingAs($otherUser);

    $this->put("/categories/{$category->id}", [
        'name' => 'Changed',
        'type' => 'expense',
        'icon' => 'tag',
        'color' => '#000000',
    ])->assertNotFound();

    $this->delete("/categories/{$category->id}")
        ->assertNotFound();

    expect($category->fresh()->name)->not->toBe('Changed');
});

test('a user can create, update, and delete transactions', function () {
    $user = User::factory()->create();
    $category = Category::factory()->for($user)->create([
        'type' => 'expense',
        'name' => 'Groceries',
    ]);
    $this->actingAs($user);

    $this->post('/transactions', [
        'type' => 'expense',
        'amount' => '125000',
        'description' => 'Weekly groceries',
        'category_id' => $category->id,
        'date' => '2026-12-13',
        'notes' => 'Market run',
    ])->assertRedirect();

    $transaction = Transaction::where('user_id', $user->id)->first();

    expect($transaction)
        ->description->toBe('Weekly groceries')
        ->amount->toBe('125000.00');

    $this->put("/transactions/{$transaction->id}", [
        'type' => 'expense',
        'amount' => '130000',
        'description' => 'Updated groceries',
        'category_id' => $category->id,
        'date' => '2026-12-14',
        'notes' => null,
    ])->assertRedirect();

    expect($transaction->fresh())
        ->description->toBe('Updated groceries')
        ->amount->toBe('130000.00');

    $this->delete("/transactions/{$transaction->id}")
        ->assertRedirect();

    expect(Transaction::whereKey($transaction->id)->exists())->toBeFalse();
});

test('a user cannot modify another users transactions', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $transaction = Transaction::factory()->for($owner)->uncategorised()->create();

    $this->actingAs($otherUser);

    $this->put("/transactions/{$transaction->id}", [
        'type' => 'expense',
        'amount' => '100',
        'description' => 'Changed',
        'category_id' => null,
        'date' => '2026-12-13',
        'notes' => null,
    ])->assertNotFound();

    $this->delete("/transactions/{$transaction->id}")
        ->assertNotFound();

    expect($transaction->fresh()->description)->not->toBe('Changed');
});
