<x-layouts.app title="Reports" description="Understand your habits and see how your money moves over time.">
    <nav aria-label="Report period" class="flex flex-wrap gap-2">
        @foreach ($ranges as $rangeKey => $rangeLabel)
            <x-button size="sm" :variant="$rangeKey === $selectedRange ? 'primary' : 'secondary'"
                href="{{ route('reports.index', ['range' => $rangeKey]) }}"
                :aria-current="$rangeKey === $selectedRange ? 'page' : null">
                {{ $rangeLabel }}
            </x-button>
        @endforeach
    </nav>
    <p class="mt-3 text-sm text-muted">
        {{ $periodStart->format('M j, Y') }} – {{ $periodEnd->format('M j, Y') }} · {{ number_format($transactionCount) }} {{ Str::plural('transaction', $transactionCount) }}
    </p>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Income" :amount="$income" icon="arrow-down-left" goodWhenUp />
        <x-stat-card label="Expenses" :amount="$expenses" icon="arrow-up-right" :goodWhenUp="false" />
        <x-stat-card label="Net savings" :amount="$net" icon="wallet" goodWhenUp />
    </div>

    @if ($transactionCount === 0)
        <x-card class="mt-6">
            <x-empty-state icon="pie-chart" title="No transactions in this period" description="Pick a different period or add transactions to see your reports." />
        </x-card>
    @else
        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <x-card title="Income vs. expenses" :description="$savingsRate !== null ? 'You saved '.$savingsRate.'% of your income.' : null">
                <x-charts.bar :data="$monthlyData" height="h-52" />
            </x-card>

            <x-card title="Spending by category">
                @if ($spendingByCategory)
                    <x-charts.donut :segments="$spendingByCategory" />
                @else
                    <x-empty-state icon="pie-chart" title="No spending" description="No expenses were recorded in this period." />
                @endif
            </x-card>

            @foreach ([
                ['title' => 'Expense breakdown', 'rows' => $spendingByCategory, 'empty' => 'No expenses were recorded in this period.'],
                ['title' => 'Income breakdown', 'rows' => $incomeByCategory, 'empty' => 'No income was recorded in this period.'],
            ] as $breakdown)
                <x-card :title="$breakdown['title']">
                    @if ($breakdown['rows'])
                        <ul class="flex flex-col divide-y divide-line">
                            @foreach ($breakdown['rows'] as $row)
                                <li class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                                    <x-category-icon :category="$row" size="sm" />
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-3 text-sm">
                                            <span class="truncate font-medium text-ink">{{ $row['label'] }}</span>
                                            <x-money :amount="$row['total']" class="font-semibold text-ink" />
                                        </div>
                                        <div class="mt-1.5 flex items-center gap-3">
                                            <x-progress :value="$row['share']" :max="100" :label="$row['label'].' share'" class="flex-1" />
                                            <span class="w-24 shrink-0 text-right text-xs text-muted tabular-nums">
                                                {{ $row['share'] }}% · {{ $row['count'] }} {{ Str::plural('item', $row['count']) }}
                                            </span>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <x-empty-state icon="tag" title="Nothing here" :description="$breakdown['empty']" />
                    @endif
                </x-card>
            @endforeach
        </div>
    @endif
</x-layouts.app>
