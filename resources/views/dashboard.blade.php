<x-layouts.app title="Overview" description="Your personal finance summary.">
    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Balance" :amount="$balance" icon="wallet" goodWhenUp />
        <x-stat-card label="Income" :amount="$income" icon="arrow-down-left" goodWhenUp />
        <x-stat-card label="Expenses" :amount="$expenses" icon="arrow-up-right" :goodWhenUp="false" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <x-card title="Income vs. expenses">
            @if ($income > 0 || $expenses > 0)
                <x-charts.bar :data="$monthlyData" height="h-52" />
            @else
                <x-empty-state icon="bar-chart" title="No chart data" description="Charts will appear here when transactions are available." />
            @endif
        </x-card>
        <x-card title="Spending by category">
            @if ($spendingByCategory)
                <x-charts.donut :segments="$spendingByCategory" />
            @else
                <x-empty-state icon="pie-chart" title="No spending data" description="Category breakdowns will appear here when transactions are available." />
            @endif
        </x-card>
        <x-card title="Recent transactions" :padded="false">
            @if ($recentTransactions->isNotEmpty())
                @php
                    $categoryData = $recentTransactions
                        ->filter(fn ($transaction) => $transaction->category)
                        ->mapWithKeys(fn ($transaction) => [$transaction->category->slug => [
                            'name' => $transaction->category->name,
                            'icon' => $transaction->category->icon,
                            'color' => $transaction->category->color,
                        ]])
                        ->all();
                    $categoryData['uncategorised'] = [
                        'name' => 'Uncategorised',
                        'icon' => 'tag',
                        'color' => '#94A3B8',
                    ];
                @endphp
                @if ($categoryData)
                    @php
                        $tableTransactions = $recentTransactions->map(fn ($transaction) => [
                            'category' => $transaction->category?->slug ?? 'uncategorised',
                            'type' => $transaction->type,
                            'amount' => (float) $transaction->amount,
                            'description' => $transaction->description,
                            'date' => $transaction->date,
                            'notes' => $transaction->notes,
                        ]);
                    @endphp
                    <x-transactions-table :transactions="$tableTransactions" :categories="$categoryData" withView />
                @else
                    <x-empty-state icon="receipt" title="No transactions yet" description="Your recent transactions will appear here once they are connected to the database." />
                @endif
            @else
                <x-empty-state icon="receipt" title="No transactions yet" description="Your recent transactions will appear here once they are connected to the database." />
            @endif
        </x-card>
        <x-card title="Budgets to watch">
            @if ($budgetsToWatch->isNotEmpty())
                <div class="space-y-4">
                    @foreach ($budgetsToWatch as $budget)
                        <div>
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <span class="font-medium text-ink">{{ $budget['category']->name }}</span>
                                <span class="text-muted tabular-nums">{{ number_format($budget['spent']) }} / {{ number_format($budget['amount']) }}</span>
                            </div>
                            <x-progress :value="$budget['percentage']" :status="$budget['percentage'] >= 100 ? 'danger' : ($budget['percentage'] >= 85 ? 'warning' : 'success')" class="mt-2" />
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state icon="target" title="No budgets yet" description="Budget summaries will appear here once budget data is available." />
            @endif
        </x-card>
    </div>
</x-layouts.app>
