<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Notifications\BudgetLimitReached;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->only(['search', 'type', 'category', 'from', 'to']);
        $type = $request->route('type');
        if (in_array($type, ['income', 'expense'], true)) {
            $query['type'] = $type;
        }

        $transactions = $request->user()
            ->transactions()
            ->with('category')
            ->when(is_string($query['search'] ?? null) && trim($query['search']) !== '', function ($transactions) use ($query) {
                $search = trim($query['search']);
                $transactions->where(function ($transactions) use ($search) {
                    $transactions
                        ->where('description', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%");
                });
            })
            ->when(in_array($query['type'] ?? null, ['income', 'expense'], true), function ($transactions) use ($query) {
                $transactions->where('type', $query['type']);
            })
            ->when(is_string($query['category'] ?? null) && $query['category'] !== '', function ($transactions) use ($query) {
                $category = Category::where('user_id', $request->user()->id)
                    ->where('slug', $query['category'])
                    ->first();

                if ($category) {
                    $transactions->where('category_id', $category->id);
                } else {
                    $transactions->whereRaw('1 = 0');
                }
            })
            ->when(is_string($query['from'] ?? null) && $query['from'] !== '', fn ($transactions) => $transactions->whereDate('date', '>=', $query['from']))
            ->when(is_string($query['to'] ?? null) && $query['to'] !== '', fn ($transactions) => $transactions->whereDate('date', '<=', $query['to']))
            ->latest('date')
            ->latest('id')
            ->get();

        $categories = $request->user()
            ->categories()
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('transactions.index', [
            'transactions' => $transactions,
            'categories' => $categories,
            'type' => $query['type'] ?? null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTransaction($request);

        $transaction = $request->user()->transactions()->create($validated);
        $this->notifyIfBudgetExceeded($transaction);

        return redirect()->back()
            ->with('status', 'Transaction created.');
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeOwner($request, $transaction);

        $validated = $this->validateTransaction($request);

        $transaction->update($validated);
        $this->notifyIfBudgetExceeded($transaction);

        return redirect()->back()
            ->with('status', 'Transaction updated.');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeOwner($request, $transaction);

        $transaction->delete();

        return redirect()->back()
            ->with('status', 'Transaction deleted.');
    }

    private function validateTransaction(Request $request): array
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['required', 'string', 'max:255'],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('user_id', $request->user()->id)
                    ->where('type', $request->input('type')),
            ],
            'date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        return $validated;
    }

    /**
     * Send a one-per-month notification when an expense pushes its category over budget.
     */
    private function notifyIfBudgetExceeded(Transaction $transaction): void
    {
        if ($transaction->type !== 'expense' || $transaction->category_id === null) {
            return;
        }

        $user = $transaction->user;
        $budget = $user->budgets()
            ->with('category')
            ->where('category_id', $transaction->category_id)
            ->where('notify', true)
            ->first();

        if ($budget === null) {
            return;
        }

        $currentMonthStart = now()->startOfMonth();
        $spent = (float) $user->transactions()
            ->where('category_id', $budget->category_id)
            ->where('type', 'expense')
            ->where('date', '>=', $currentMonthStart)
            ->sum('amount');

        $alreadyNotifiedThisMonth = $user->notifications()
            ->where('type', BudgetLimitReached::class)
            ->where('data->budget_id', $budget->id)
            ->where('created_at', '>=', $currentMonthStart)
            ->exists();

        if ($spent >= (float) $budget->amount && ! $alreadyNotifiedThisMonth) {
            $user->notify(new BudgetLimitReached($budget, $spent));
        }
    }

    private function authorizeOwner(Request $request, Transaction $transaction): void
    {
        abort_unless($transaction->user_id === $request->user()->id, 404);
    }
}
