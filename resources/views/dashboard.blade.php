<x-layouts.app title="Overview" description="Your personal finance summary.">
    <x-card>
        <x-empty-state icon="wallet" title="No financial data yet" description="Your dashboard will show your balance, activity and insights once real transaction data is connected." />
    </x-card>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <x-card title="Income vs. expenses">
            <x-empty-state icon="bar-chart" title="No chart data" description="Charts will appear here when transactions are available." />
        </x-card>
        <x-card title="Spending by category">
            <x-empty-state icon="pie-chart" title="No spending data" description="Category breakdowns will appear here when transactions are available." />
        </x-card>
        <x-card title="Recent transactions" :padded="false">
            <x-empty-state icon="receipt" title="No transactions yet" description="Your recent transactions will appear here once they are connected to the database." />
        </x-card>
        <x-card title="Budgets to watch">
            <x-empty-state icon="target" title="No budgets yet" description="Budget summaries will appear here once budget data is available." />
        </x-card>
    </div>
</x-layouts.app>
