@php
    $query = fn (string $key): ?string => is_string(request($key)) && request($key) !== '' ? request($key) : null;
    $type = $type ?? (in_array($query('type'), ['income', 'expense'], true) ? $query('type') : null);
    $filters = [
        'search' => trim((string) $query('search')),
        'category' => $query('category'),
        'from' => $query('from'),
        'to' => $query('to'),
    ];
    $hasFilters = collect($filters)->filter(fn ($value) => $value !== null && $value !== '')->isNotEmpty();

    $pageTitle = match ($type) {
        'income' => 'Income',
        'expense' => 'Expenses',
        default => 'Transactions',
    };
    $pageDescription = match ($type) {
        'income' => 'Every shilling that came in, in one place.',
        'expense' => 'Everything you spent, ready to review.',
        default => 'Search, filter and manage all of your income and expenses.',
    };
    $baseRoute = match ($type) {
        'income' => route('income'),
        'expense' => route('expenses'),
        default => route('transactions.index'),
    };
@endphp

<x-layouts.app :title="$pageTitle" :description="$pageDescription">
    <x-slot:actions>
        <x-button icon="plus" data-dialog-open="transaction-modal"
            :data-dialog-fill="json_encode(['title' => 'Add transaction', 'fields' => ['type' => 'expense', 'amount' => '', 'description' => '', 'category_id' => '', 'date' => now()->toDateString(), 'notes' => '']])">
            Add transaction
        </x-button>
    </x-slot:actions>

    <x-card :padded="false">
        <form method="GET" action="{{ $baseRoute }}" class="grid gap-3 border-b border-line p-4 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.6fr)_repeat(4,minmax(0,1fr))_auto] lg:items-end">
            <div class="flex flex-col gap-1.5 sm:col-span-2 lg:col-span-1">
                <label for="search" class="text-xs font-medium text-muted">Search</label>
                <div class="relative">
                    <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400" />
                    <input id="search" type="search" name="search" value="{{ $filters['search'] }}" placeholder="Search by description"
                        class="h-10 w-full rounded-lg border border-line bg-surface pr-3 pl-9 text-sm shadow-xs placeholder:text-slate-400 hover:border-slate-300 focus:border-brand-600 focus:ring-3 focus:ring-brand-600/15 focus:outline-none">
                </div>
            </div>

            @unless (request()->routeIs('income', 'expenses'))
                <div class="flex flex-col gap-1.5">
                    <label for="filter-type" class="text-xs font-medium text-muted">Type</label>
                    <select id="filter-type" name="type" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-sm shadow-xs">
                        <option value="">All types</option>
                        <option value="income" @selected($type === 'income')>Income</option>
                        <option value="expense" @selected($type === 'expense')>Expense</option>
                    </select>
                </div>
            @endunless

            <div class="flex flex-col gap-1.5">
                <label for="filter-category" class="text-xs font-medium text-muted">Category</label>
                <select id="filter-category" name="category" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-sm shadow-xs">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="filter-from" class="text-xs font-medium text-muted">From</label>
                <input id="filter-from" type="date" name="from" value="{{ $filters['from'] }}" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-sm shadow-xs">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="filter-to" class="text-xs font-medium text-muted">To</label>
                <input id="filter-to" type="date" name="to" value="{{ $filters['to'] }}" class="h-10 w-full rounded-lg border border-line bg-surface px-3 text-sm shadow-xs">
            </div>

            <div class="flex gap-2 sm:col-span-2 lg:col-span-1">
                <x-button type="submit" variant="secondary" icon="filter" class="flex-1 lg:flex-none">Apply</x-button>
                @if ($hasFilters || $type)
                    <x-button variant="ghost" :href="$baseRoute">Reset</x-button>
                @endif
            </div>
        </form>

        @if ($transactions->isNotEmpty())
            @php
                $categoryData = $categories
                    ->mapWithKeys(fn ($category) => [$category->slug => [
                        'name' => $category->name,
                        'icon' => $category->icon,
                        'color' => $category->color,
                    ]])
                    ->all();
                $categoryData['uncategorised'] = [
                    'name' => 'Uncategorised',
                    'icon' => 'tag',
                    'color' => '#94A3B8',
                ];
                $tableTransactions = $transactions->map(fn ($transaction) => [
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
            <x-transactions-table :transactions="$tableTransactions" :categories="$categoryData" />
        @elseif ($hasFilters)
            <x-empty-state icon="search" title="No transactions found" description="There is no transaction data to match these filters yet.">
                <x-button variant="secondary" :href="$baseRoute">Clear filters</x-button>
            </x-empty-state>
        @else
            <x-empty-state icon="receipt" title="No transactions yet" description="Transactions will appear here once they are connected to the database." />
        @endif
    </x-card>

    <x-modal id="transaction-modal" title="Add transaction" description="Record income or an expense." width="max-w-lg">
        <form method="POST" action="{{ route('transactions.store') }}" data-default-action="{{ route('transactions.store') }}" class="flex flex-col gap-5 p-6">
            @csrf
            <input type="hidden" name="_method" value="POST">

            <x-form.type-toggle name="type" :checked="old('type', 'expense')" />

            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.input label="Amount" name="amount" type="number" step="0.01" min="0.01" required />

                <x-form.input label="Date" name="date" type="date" :value="now()->toDateString()" required />
            </div>

            <x-form.input label="Description" name="description" maxlength="255" required />

            <div class="flex flex-col gap-1.5">
                <label for="transaction-category" class="text-xs font-medium text-muted">Category</label>
                <select id="transaction-category" name="category_id" data-category-select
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

            @if ($errors->any())
                <p class="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700 dark:bg-red-500/10 dark:text-red-400">
                    {{ $errors->first() }}
                </p>
            @endif

            <div class="flex justify-end gap-2 border-t border-line pt-4">
                <x-button variant="secondary" data-dialog-close>Cancel</x-button>
                <x-button type="submit" icon="check">Save transaction</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
