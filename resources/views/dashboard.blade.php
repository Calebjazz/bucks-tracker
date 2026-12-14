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
                            'id' => $transaction->id,
                            'category' => $transaction->category?->slug ?? 'uncategorised',
                            'category_id' => $transaction->category_id,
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
            <x-slot:actions>
                <x-button variant="secondary" size="sm" href="{{ route('budgets.index') }}">Manage budgets</x-button>
            </x-slot:actions>
            @if ($budgetsToWatch->isNotEmpty())
                <div class="space-y-4">
                    @foreach ($budgetsToWatch as $budget)
                        <div>
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <span class="font-medium text-ink">{{ $budget['category']->name }}</span>
                                <span class="text-muted tabular-nums">{{ number_format($budget['spent']) }} / {{ number_format($budget['amount']) }}</span>
                            </div>
                            <x-progress :value="$budget['percentage']" :max="100" :status="$budget['percentage'] >= 100 ? 'exceeded' : ($budget['percentage'] >= 85 ? 'warning' : 'ok')" class="mt-2" />
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state icon="target" title="No budgets yet" description="Set a monthly limit for an expense category to see it here." />
            @endif
        </x-card>
    </div>

    <x-modal id="transaction-modal" title="Edit transaction" description="Update this transaction." width="max-w-lg">
        <form method="POST" action="{{ route('transactions.store') }}" data-default-action="{{ route('transactions.store') }}" class="flex flex-col gap-5 p-6">
            @csrf
            <input type="hidden" name="_method" value="POST">
            <x-form.type-toggle name="type" checked="expense" />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.input label="Amount" name="amount" type="number" step="0.01" min="0.01" required />
                <x-form.input label="Date" name="date" type="date" required />
            </div>
            <x-form.input label="Description" name="description" maxlength="255" required />
            <div class="flex flex-col gap-1.5">
                <label for="dashboard-transaction-category" class="text-xs font-medium text-muted">Category</label>
                <select id="dashboard-transaction-category" name="category_id" data-category-select
                    class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-sm shadow-xs">
                    <option value="">Uncategorised</option>
                    @foreach (['expense', 'income'] as $type)
                        <optgroup label="{{ ucfirst($type) }}" data-type="{{ $type }}">
                            @foreach ($categories->where('type', $type) as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <x-form.textarea label="Notes" name="notes" rows="3" />
            <div class="flex justify-end gap-2 border-t border-line pt-4">
                <x-button variant="secondary" data-dialog-close>Cancel</x-button>
                <x-button type="submit" icon="check">Save transaction</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
