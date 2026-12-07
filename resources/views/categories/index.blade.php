<x-layouts.app title="Categories" description="Organise your transactions so your reports make sense.">
    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Expense categories">
            <x-empty-state icon="tag" title="No expense categories yet" description="Expense categories will appear here once category data is connected." />
        </x-card>

        <x-card title="Income categories">
            <x-empty-state icon="tag" title="No income categories yet" description="Income categories will appear here once category data is connected." />
        </x-card>
    </div>
</x-layouts.app>
