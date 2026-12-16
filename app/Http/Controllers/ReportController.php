<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * The selectable report periods, keyed by their query string value.
     *
     * @var array<string, string>
     */
    public const RANGES = [
        'this-month' => 'This month',
        'last-month' => 'Last month',
        '3-months' => 'Last 3 months',
        '6-months' => 'Last 6 months',
        '12-months' => 'Last 12 months',
    ];

    public const DEFAULT_RANGE = '6-months';

    public function index(Request $request): View
    {
        $range = $request->query('range');
        $range = is_string($range) && array_key_exists($range, self::RANGES) ? $range : self::DEFAULT_RANGE;

        [$periodStart, $periodEnd] = $this->periodFor($range);

        $transactions = $request->user()
            ->transactions()
            ->with('category')
            ->whereBetween('date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->get();

        $income = $this->sumAmounts($transactions->where('type', 'income'));
        $expenses = $this->sumAmounts($transactions->where('type', 'expense'));

        return view('reports.index', [
            'ranges' => self::RANGES,
            'selectedRange' => $range,
            'periodStart' => $periodStart,
            'periodEnd' => $periodEnd,
            'income' => $income,
            'expenses' => $expenses,
            'net' => $income - $expenses,
            'savingsRate' => $income > 0 ? round((($income - $expenses) / $income) * 100, 1) : null,
            'transactionCount' => $transactions->count(),
            'monthlyData' => $this->monthlyTotals($transactions, $periodStart, $periodEnd),
            'spendingByCategory' => $this->categoryBreakdown($transactions->where('type', 'expense')),
            'incomeByCategory' => $this->categoryBreakdown($transactions->where('type', 'income')),
        ]);
    }

    /**
     * Get the first and last day covered by the given range.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function periodFor(string $range): array
    {
        return match ($range) {
            'this-month' => [now()->startOfMonth(), now()->endOfMonth()],
            'last-month' => [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()],
            '3-months' => [now()->subMonthsNoOverflow(2)->startOfMonth(), now()->endOfMonth()],
            '12-months' => [now()->subMonthsNoOverflow(11)->startOfMonth(), now()->endOfMonth()],
            default => [now()->subMonthsNoOverflow(5)->startOfMonth(), now()->endOfMonth()],
        };
    }

    /**
     * Total income and expenses for every month in the period, oldest first.
     *
     * @param  Collection<int, Transaction>  $transactions
     * @return list<array{label: string, full: string, income: float, expense: float}>
     */
    private function monthlyTotals(Collection $transactions, Carbon $periodStart, Carbon $periodEnd): array
    {
        $months = [];

        for ($month = $periodStart->copy(); $month->lte($periodEnd); $month->addMonthNoOverflow()) {
            $months[$month->format('Y-m')] = [
                'label' => $month->format('M'),
                'full' => $month->format('F Y'),
                'income' => 0.0,
                'expense' => 0.0,
            ];
        }

        foreach ($transactions as $transaction) {
            $key = $transaction->date->format('Y-m');

            if (isset($months[$key])) {
                $months[$key][$transaction->type] += (float) $transaction->amount;
            }
        }

        return array_values($months);
    }

    /**
     * Group transactions by category, largest total first.
     *
     * @param  Collection<int, Transaction>  $transactions
     * @return list<array{label: string, icon: string, color: string, value: int, total: float, count: int, share: float}>
     */
    private function categoryBreakdown(Collection $transactions): array
    {
        $grandTotal = $this->sumAmounts($transactions);

        return $transactions
            ->groupBy(fn (Transaction $transaction): string => (string) ($transaction->category_id ?? 'none'))
            ->map(function (Collection $group) use ($grandTotal): array {
                $category = $group->first()->category;
                $total = $this->sumAmounts($group);

                return [
                    'label' => $category?->name ?? 'Uncategorised',
                    'icon' => $category?->icon ?? 'tag',
                    'color' => $category?->color ?? '#94A3B8',
                    'value' => (int) round($total),
                    'total' => $total,
                    'count' => $group->count(),
                    'share' => $grandTotal > 0 ? round(($total / $grandTotal) * 100, 1) : 0.0,
                ];
            })
            ->sortByDesc('total')
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, Transaction>  $transactions
     */
    private function sumAmounts(Collection $transactions): float
    {
        return (float) $transactions->sum(fn (Transaction $transaction): float => (float) $transaction->amount);
    }
}
