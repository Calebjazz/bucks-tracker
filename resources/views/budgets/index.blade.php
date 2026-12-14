<x-layouts.app title="Budgets" description="Set monthly limits per category and stay ahead of overspending.">
    <x-slot:actions>
        <x-button variant="secondary" icon="tag" href="{{ route('categories.index') }}">Manage categories</x-button>
        @if ($categories->isNotEmpty())
            <x-button icon="plus" data-dialog-open="budget-modal"
                :data-dialog-fill="json_encode(['title' => 'Add budget', 'fields' => ['category_id' => old('category_id', ''), 'amount' => old('amount', '')]])">
                Add budget
            </x-button>
        @endif
    </x-slot:actions>

    @if ($errors->any())
        <p role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
            {{ $errors->first() }}
        </p>
    @endif

    <x-card title="Monthly budgets">
        @if ($budgets->isNotEmpty())
            <div class="flex flex-col divide-y divide-line">
                @foreach ($budgets as $budget)
                    <div data-deletable class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                        <x-category-icon :category="$budget->category" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-ink">{{ $budget->category->name }}</p>
                            <p class="mt-0.5 text-xs capitalize text-muted">{{ $budget->period }} limit</p>
                        </div>
                        <p class="text-sm font-medium tabular-nums text-ink">{{ number_format((float) $budget->amount, 2) }}</p>
                        <div class="flex items-center gap-1">
                            <x-button variant="ghost" size="sm" icon="pencil" aria-label="Edit {{ $budget->category->name }} budget"
                                data-dialog-open="budget-modal"
                                :data-dialog-fill="json_encode(['title' => 'Edit budget', 'fields' => ['category_id' => $budget->category_id, 'amount' => $budget->amount]])"
                                :data-budget-action="route('budgets.update', $budget)">
                            </x-button>
                            <form id="delete-budget-{{ $budget->id }}" method="POST" action="{{ route('budgets.destroy', $budget) }}">
                                @csrf
                                @method('DELETE')
                            </form>
                            <x-button variant="ghost" size="sm" icon="trash" aria-label="Delete {{ $budget->category->name }} budget"
                                :data-confirm-delete="$budget->category->name.' budget'"
                                :data-confirm-form="'delete-budget-'.$budget->id"
                                class="text-red-600 hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-500/10">
                            </x-button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state icon="target" title="No budgets yet" description="Create a monthly limit for an expense category to start tracking your spending." />
        @endif
    </x-card>

    @if ($categories->isNotEmpty())
        <x-modal id="budget-modal" title="Add budget" description="Set a monthly limit for an expense category." width="max-w-md">
            <form method="POST" action="{{ route('budgets.store') }}" data-default-action="{{ route('budgets.store') }}" class="flex flex-col gap-5 p-6">
                @csrf
                <input type="hidden" name="_method" value="POST">

                <x-form.select label="Expense category" name="category_id" required>
                    <option value="">Choose a category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </x-form.select>

                <x-form.input label="Monthly limit" name="amount" type="number" step="0.01" min="0.01" required />

                <div class="flex justify-end gap-2 border-t border-line pt-4">
                    <x-button variant="secondary" data-dialog-close>Cancel</x-button>
                    <x-button type="submit" icon="check">Save budget</x-button>
                </div>
            </form>
        </x-modal>
    @endif
</x-layouts.app>
