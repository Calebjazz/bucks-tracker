<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $transactions = $user->transactions()
            ->with('category')
            ->latest('date')
            ->latest('id')
            ->get();

        $income = (float) $transactions
            ->where('type', 'income')
            ->sum(fn ($transaction): float => (float) $transaction->amount);
        $expenses = (float) $transactions
            ->where('type', 'expense')
            ->sum(fn ($transaction): float => (float) $transaction->amount);

        $monthlyData = collect(range(5, 0))
            ->map(function (int $monthsAgo): array {
                $month = now()->subMonthsNoOverflow($monthsAgo)->startOfMonth();

                return [
                    'month' => $month,
                    'income' => 0,
                    'expense' => 0,
                ];
            })
            ->keyBy(fn (array $month): string => $month['month']->format('Y-m'))
            ->map(function (array $month): array {
                $month['label'] = $month['month']->format('M');
                $month['full'] = $month['month']->format('F Y');

                return $month;
            });

        foreach ($transactions as $transaction) {
            $key = $transaction->date->format('Y-m');
            if (! $monthlyData->has($key)) {
                continue;
            }

            $month = $monthlyData->get($key);
            $month[$transaction->type] += (float) $transaction->amount;
            $monthlyData->put($key, $month);
        }

        $monthlyData = $monthlyData->values()->all();

        $spendingRows = $user->transactions()
            ->where('type', 'expense')
            ->whereNotNull('category_id')
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->with('category')
            ->get();

        $spendingByCategory = $spendingRows
            ->map(fn ($row): array => [
                'label' => $row->category->name,
                'value' => (int) round((float) $row->total),
                'color' => $row->category->color,
            ])
            ->sortByDesc('value')
            ->values()
            ->all();

        $uncategorisedExpense = (float) $user->transactions()
            ->where('type', 'expense')
            ->whereNull('category_id')
            ->sum('amount');

        if ($uncategorisedExpense > 0) {
            $spendingByCategory[] = [
                'label' => 'Uncategorised',
                'value' => (int) round($uncategorisedExpense),
                'color' => '#94A3B8',
            ];
        }

        $currentMonthStart = now()->startOfMonth();
        $budgets = $user->budgets()
            ->with('category')
            ->get()
            ->map(function ($budget) use ($currentMonthStart): array {
                $spent = (float) $budget->category->transactions()
                    ->where('user_id', $budget->user_id)
                    ->where('type', 'expense')
                    ->where('date', '>=', $currentMonthStart)
                    ->sum('amount');
                $limit = (float) $budget->amount;

                return [
                    'category' => $budget->category,
                    'amount' => $limit,
                    'spent' => $spent,
                    'percentage' => $limit > 0 ? (int) round(($spent / $limit) * 100) : 0,
                ];
            })
            ->sortByDesc('percentage')
            ->values();

        $recentTransactions = $transactions->take(5);
        $categories = $user->categories()
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('dashboard', [
            'balance' => $income - $expenses,
            'income' => $income,
            'expenses' => $expenses,
            'monthlyData' => $monthlyData,
            'spendingByCategory' => $spendingByCategory,
            'categorySpending' => $spendingByCategory,
            'recentTransactions' => $recentTransactions,
            'budgetsToWatch' => $budgets,
            'budgets' => $budgets,
            'categories' => $categories,
        ]);
    }
}
