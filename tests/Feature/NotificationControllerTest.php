<?php

use App\Models\Budget;
use App\Models\Category;
use App\Models\User;
use App\Notifications\BudgetLimitReached;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * @return array{0: User, 1: Category}
 */
function userWithBudget(bool $notify = true): array
{
    $user = User::factory()->create();
    $category = Category::factory()->for($user)->create(['type' => 'expense', 'name' => 'Groceries']);
    Budget::factory()->for($user)->for($category)->create(['amount' => '100.00', 'notify' => $notify]);

    return [$user, $category];
}

function expensePayload(Category $category, string $amount): array
{
    return [
        'type' => 'expense',
        'amount' => $amount,
        'description' => 'Shopping',
        'category_id' => $category->id,
        'date' => now()->toDateString(),
    ];
}

test('going over a budget creates one notification per month', function () {
    [$user, $category] = userWithBudget();
    $this->actingAs($user);

    $this->post(route('transactions.store'), expensePayload($category, '60.00'));
    expect($user->notifications()->count())->toBe(0);

    $this->post(route('transactions.store'), expensePayload($category, '50.00'));
    $this->post(route('transactions.store'), expensePayload($category, '20.00'));

    $notification = $user->notifications()->sole();

    expect($notification->type)->toBe(BudgetLimitReached::class)
        ->and($notification->data['title'])->toContain('110%')->toContain('Groceries')
        ->and($notification->read_at)->toBeNull();
});

test('budgets with notifications turned off stay silent', function () {
    [$user, $category] = userWithBudget(notify: false);

    $this->actingAs($user)->post(route('transactions.store'), expensePayload($category, '500.00'));

    expect($user->notifications()->count())->toBe(0);
});

test('unread notifications appear in the top bar', function () {
    [$user, $category] = userWithBudget();
    $this->actingAs($user)->post(route('transactions.store'), expensePayload($category, '150.00'));

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Notifications, 1 unread')
        ->assertSee('of your Groceries budget this month.');
});

test('opening a notification marks it read and follows its link', function () {
    [$user, $category] = userWithBudget();
    $this->actingAs($user)->post(route('transactions.store'), expensePayload($category, '150.00'));
    $notification = $user->notifications()->sole();

    $this->get(route('notifications.show', $notification->id))
        ->assertRedirect(route('budgets.index'));

    expect($notification->fresh()->read_at)->not->toBeNull();
});

test('a user can mark all notifications as read', function () {
    [$user, $category] = userWithBudget();
    $this->actingAs($user)->post(route('transactions.store'), expensePayload($category, '150.00'));

    $this->from(route('dashboard'))
        ->post(route('notifications.read-all'))
        ->assertRedirect(route('dashboard'));

    expect($user->unreadNotifications()->count())->toBe(0);
});

test('a user cannot open another user\'s notification', function () {
    [$owner, $category] = userWithBudget();
    $this->actingAs($owner)->post(route('transactions.store'), expensePayload($category, '150.00'));
    $notification = $owner->notifications()->sole();

    $this->actingAs(User::factory()->create())
        ->get(route('notifications.show', $notification->id))
        ->assertNotFound();

    expect($notification->fresh()->read_at)->toBeNull();
});
