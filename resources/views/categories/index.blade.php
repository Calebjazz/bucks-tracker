@php
    $expenseCategories = $categories->where('type', 'expense');
    $incomeCategories = $categories->where('type', 'income');
    $iconOptions = ['home', 'utensils', 'car', 'zap', 'shopping-cart', 'tv', 'heart', 'briefcase', 'gift', 'graduation-cap', 'plane', 'tag'];
@endphp

<x-layouts.app title="Categories" description="Organise your transactions so your reports make sense.">
    <x-slot:actions>
        <x-button icon="plus" data-dialog-open="category-modal"
            :data-dialog-fill="json_encode(['title' => 'Add category', 'fields' => ['name' => '', 'type' => 'expense', 'icon' => 'tag', 'color' => '#0F766E']])">
            Add category
        </x-button>
    </x-slot:actions>

    <div class="grid gap-6 lg:grid-cols-2">
        @foreach ([
            ['title' => 'Expense categories', 'type' => 'expense', 'items' => $expenseCategories],
            ['title' => 'Income categories', 'type' => 'income', 'items' => $incomeCategories],
        ] as $group)
            <x-card :title="$group['title']">
                @if ($group['items']->isEmpty())
                    <x-empty-state icon="tag" title="No {{ $group['type'] }} categories yet" description="{{ ucfirst($group['type']) }} categories you add will appear here." />
                @else
                    <div class="flex flex-col divide-y divide-line">
                        @foreach ($group['items'] as $category)
                            <div data-deletable class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                                <x-category-icon :category="$category" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-ink">{{ $category->name }}</p>
                                    <p class="mt-0.5 text-xs capitalize text-muted">{{ $category->type }}</p>
                                </div>
                                <div class="flex items-center gap-1">
                                    <x-button variant="ghost" size="sm" icon="pencil" aria-label="Edit {{ $category->name }}"
                                        data-dialog-open="category-modal"
                                        :data-dialog-fill="json_encode(['title' => 'Edit category', 'fields' => ['name' => $category->name, 'type' => $category->type, 'icon' => $category->icon, 'color' => $category->color]])"
                                        :data-category-action="route('categories.update', $category)">
                                    </x-button>
                                    <form id="delete-category-{{ $category->id }}" method="POST" action="{{ route('categories.destroy', $category) }}">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <x-button variant="ghost" size="sm" icon="trash" aria-label="Delete {{ $category->name }}"
                                        :data-confirm-delete="$category->name"
                                        :data-confirm-form="'delete-category-'.$category->id"
                                        class="text-red-600 hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-500/10">
                                    </x-button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>
        @endforeach
    </div>

    <x-modal id="category-modal" title="Add category" description="Create a category for income or expenses." width="max-w-md">
        <form method="POST" action="{{ route('categories.store') }}" data-default-action="{{ route('categories.store') }}" class="flex flex-col gap-5 p-6">
            @csrf
            <input type="hidden" name="_method" value="POST">

            <x-form.input label="Category name" name="name" maxlength="40" required />

            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.select label="Type" name="type" required>
                    <option value="expense">Expense</option>
                    <option value="income">Income</option>
                </x-form.select>

                <x-form.select label="Icon" name="icon" required>
                    @foreach ($iconOptions as $icon)
                        <option value="{{ $icon }}">{{ Str::headline($icon) }}</option>
                    @endforeach
                </x-form.select>
            </div>

            <x-form.input label="Color" name="color" type="color" value="#0F766E" required />

            <div class="flex justify-end gap-2 border-t border-line pt-4">
                <x-button variant="secondary" data-dialog-close>Cancel</x-button>
                <x-button type="submit" icon="check">Save category</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
