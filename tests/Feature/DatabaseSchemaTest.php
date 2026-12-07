<?php

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('new users get default preferences', function () {
    $user = User::factory()->create()->fresh();

    expect($user->currency)->toBe('TZS')
        ->and($user->week_start)->toBe('monday');
});

test('a transaction belongs to its user and category', function () {
    $transaction = Transaction::factory()->create(['amount' => 12500.5]);

    expect($transaction->user->transactions->pluck('id')->all())->toBe([$transaction->id])
        ->and($transaction->category->user_id)->toBe($transaction->user_id)
        ->and($transaction->fresh()->amount)->toBe('12500.50')
        ->and($transaction->fresh()->date->toDateString())->toBe($transaction->date->toDateString());
});

test('deleting a category leaves its transactions uncategorised and removes its budgets', function () {
    $category = Category::factory()->create();
    $transaction = Transaction::factory()->for($category->user)->for($category)->create();
    $budget = Budget::factory()->for($category->user)->for($category)->create();

    $category->delete();

    expect($transaction->fresh()->category_id)->toBeNull()
        ->and(Budget::find($budget->id))->toBeNull();
});

test('deleting a user removes all of their data', function () {
    $user = User::factory()->create();
    $category = Category::factory()->for($user)->create();
    Transaction::factory()->for($user)->for($category)->create();
    Budget::factory()->for($user)->for($category)->create();

    $user->delete();

    expect(Category::count())->toBe(0)
        ->and(Transaction::count())->toBe(0)
        ->and(Budget::count())->toBe(0);
});

test('a user cannot have two categories with the same slug', function () {
    $category = Category::factory()->create(['slug' => 'food']);

    Category::factory()->for($category->user)->create(['slug' => 'food']);
})->throws(QueryException::class);

test('a user cannot have two budgets for the same category and period', function () {
    $budget = Budget::factory()->create();

    Budget::factory()->for($budget->user)->for($budget->category)->create(['period' => $budget->period]);
})->throws(QueryException::class);

test('the database seeder does not insert sample records', function () {
    $this->seed();

    expect(User::count())->toBe(0)
        ->and(Category::count())->toBe(0)
        ->and(Transaction::count())->toBe(0)
        ->and(Budget::count())->toBe(0);
});
