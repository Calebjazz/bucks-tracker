<?php

use App\Models\Budget;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a user can create, update, and delete a budget', function () {
    $user = User::factory()->create();
    $category = Category::factory()->for($user)->create(['type' => 'expense']);
    $updatedCategory = Category::factory()->for($user)->create(['type' => 'expense']);
    $this->actingAs($user);

    $this->post(route('budgets.store'), [
        'category_id' => $category->id,
        'amount' => '250.50',
    ])->assertRedirectToRoute('budgets.index');

    $budget = Budget::where('user_id', $user->id)->sole();

    expect($budget)
        ->category_id->toBe($category->id)
        ->amount->toBe('250.50')
        ->period->toBe('monthly');

    $this->put(route('budgets.update', $budget), [
        'category_id' => $category->id,
        'amount' => '300.00',
    ])->assertRedirectToRoute('budgets.index');

    expect($budget->fresh())
        ->category_id->toBe($category->id)
        ->amount->toBe('300.00');

    $this->put(route('budgets.update', $budget), [
        'category_id' => $updatedCategory->id,
        'amount' => '350.00',
    ])->assertRedirectToRoute('budgets.index');

    expect($budget->fresh()->category_id)->toBe($updatedCategory->id);

    $this->delete(route('budgets.destroy', $budget))
        ->assertRedirectToRoute('budgets.index');

    expect(Budget::whereKey($budget->id)->exists())->toBeFalse();
});

test('a user cannot create a budget for a category they do not own or one that is not an expense', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $otherCategory = Category::factory()->for($otherUser)->create(['type' => 'expense']);
    $incomeCategory = Category::factory()->for($user)->create(['type' => 'income']);
    $this->actingAs($user);

    foreach ([$otherCategory, $incomeCategory] as $category) {
        $this->from(route('budgets.index'))
            ->post(route('budgets.store'), [
                'category_id' => $category->id,
                'amount' => '100',
            ])
            ->assertRedirectToRoute('budgets.index')
            ->assertSessionHasErrors('category_id');
    }

    expect(Budget::where('user_id', $user->id)->exists())->toBeFalse();
});

test('a user cannot create a second monthly budget for the same category', function () {
    $user = User::factory()->create();
    $category = Category::factory()->for($user)->create(['type' => 'expense']);
    Budget::factory()->for($user)->for($category)->create();
    $this->actingAs($user);

    $this->from(route('budgets.index'))
        ->post(route('budgets.store'), [
            'category_id' => $category->id,
            'amount' => '200',
        ])
        ->assertRedirectToRoute('budgets.index')
        ->assertSessionHasErrors('category_id');

    expect(Budget::where('user_id', $user->id)->count())->toBe(1);
});

test('budget changes require authentication', function () {
    $user = User::factory()->create();
    $category = Category::factory()->for($user)->create(['type' => 'expense']);
    $budget = Budget::factory()->for($user)->for($category)->create();
    $payload = [
        'category_id' => $category->id,
        'amount' => '200',
    ];

    $this->post(route('budgets.store'), $payload)
        ->assertRedirectToRoute('login');

    $this->put(route('budgets.update', $budget), $payload)
        ->assertRedirectToRoute('login');

    $this->delete(route('budgets.destroy', $budget))
        ->assertRedirectToRoute('login');
});

test('a user cannot update or delete another users budget', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $budget = Budget::factory()->for($owner)->create();
    $otherCategory = Category::factory()->for($otherUser)->create(['type' => 'expense']);
    $this->actingAs($otherUser);

    $this->put(route('budgets.update', $budget), [
        'category_id' => $otherCategory->id,
        'amount' => '500',
    ])->assertNotFound();

    $this->delete(route('budgets.destroy', $budget))
        ->assertNotFound();

    expect($budget->fresh()->amount)->toBe($budget->amount);
});

test('the budget page lists the signed-in users budgets and expense categories', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $category = Category::factory()->for($user)->create([
        'name' => 'Groceries',
        'type' => 'expense',
    ]);
    $incomeCategory = Category::factory()->for($user)->create([
        'name' => 'Salary',
        'type' => 'income',
    ]);
    $otherCategory = Category::factory()->for($otherUser)->create([
        'name' => 'Other groceries',
        'type' => 'expense',
    ]);
    Budget::factory()->for($user)->for($category)->create(['amount' => 275]);
    $this->actingAs($user);

    $this->get(route('budgets.index'))
        ->assertOk()
        ->assertSee('Groceries')
        ->assertSee('275.00')
        ->assertDontSee('Salary')
        ->assertDontSee('Other groceries');
});

test('the dashboard links to budget management and shows the users budget', function () {
    $user = User::factory()->create();
    $category = Category::factory()->for($user)->create([
        'name' => 'Groceries',
        'type' => 'expense',
    ]);
    Budget::factory()->for($user)->for($category)->create(['amount' => 500]);
    $this->actingAs($user);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Manage budgets')
        ->assertSee('Groceries')
        ->assertSee('0 / 500');
});
