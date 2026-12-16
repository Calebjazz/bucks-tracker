<?php

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->travelTo(now()->setDate(2026, 12, 16));
});

test('reports summarise the signed in user\'s transactions for the selected period', function () {
    $user = User::factory()->create();
    $food = Category::factory()->for($user)->create(['name' => 'Food', 'type' => 'expense']);
    $rent = Category::factory()->for($user)->create(['name' => 'Rent', 'type' => 'expense']);
    $salary = Category::factory()->for($user)->create(['name' => 'Salary', 'type' => 'income']);

    Transaction::factory()->for($user)->create(['type' => 'income', 'category_id' => $salary->id, 'amount' => 1000, 'date' => '2026-12-01']);
    Transaction::factory()->for($user)->create(['type' => 'expense', 'category_id' => $rent->id, 'amount' => 300, 'date' => '2026-12-02']);
    Transaction::factory()->for($user)->create(['type' => 'expense', 'category_id' => $food->id, 'amount' => 100, 'date' => '2026-12-03']);
    Transaction::factory()->for($user)->create(['type' => 'expense', 'category_id' => null, 'amount' => 100, 'date' => '2026-12-04']);
    Transaction::factory()->for($user)->create(['type' => 'expense', 'category_id' => $food->id, 'amount' => 999, 'date' => '2026-11-20']);
    Transaction::factory()->create(['type' => 'income', 'amount' => 5000, 'date' => '2026-12-05']);

    $response = $this->actingAs($user)
        ->get(route('reports.index', ['range' => 'this-month']))
        ->assertOk()
        ->assertViewHas('selectedRange', 'this-month')
        ->assertViewHas('income', 1000.0)
        ->assertViewHas('expenses', 500.0)
        ->assertViewHas('net', 500.0)
        ->assertViewHas('savingsRate', 50.0)
        ->assertViewHas('transactionCount', 4);

    expect($response->viewData('spendingByCategory'))
        ->sequence(
            fn ($row) => $row->label->toBe('Rent')->total->toBe(300.0)->share->toBe(60.0),
            fn ($row) => $row->label->toBe('Food')->total->toBe(100.0)->count->toBe(1),
            fn ($row) => $row->label->toBe('Uncategorised')->total->toBe(100.0),
        )
        ->and($response->viewData('incomeByCategory'))->toHaveCount(1)
        ->and($response->viewData('monthlyData'))->toHaveCount(1);
});

test('reports default to the last six months and ignore unknown ranges', function (string $range) {
    $user = User::factory()->create();

    Transaction::factory()->for($user)->create(['type' => 'expense', 'amount' => 200, 'date' => '2026-07-01']);
    Transaction::factory()->for($user)->create(['type' => 'expense', 'amount' => 400, 'date' => '2026-06-30']);

    $response = $this->actingAs($user)
        ->get(route('reports.index', ['range' => $range]))
        ->assertOk()
        ->assertViewHas('selectedRange', '6-months')
        ->assertViewHas('expenses', 200.0);

    expect(collect($response->viewData('monthlyData'))->pluck('full')->all())
        ->toBe(['July 2026', 'August 2026', 'September 2026', 'October 2026', 'November 2026', 'December 2026']);
})->with(['', 'forever']);

test('reports show an empty state when there are no transactions in the period', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('reports.index', ['range' => 'last-month']))
        ->assertOk()
        ->assertViewHas('savingsRate', null)
        ->assertSee('No transactions in this period');
});
