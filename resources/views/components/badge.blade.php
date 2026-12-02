@props(['variant' => 'neutral', 'icon' => null])

@php
    $variants = [
        'neutral' => 'bg-slate-100 text-slate-700 ring-slate-500/10',
        'success' => 'bg-brand-50 dark:bg-brand-500/10 text-brand-700 dark:text-brand-400 ring-brand-600/20',
        'danger' => 'bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400 ring-red-600/15',
        'warning' => 'bg-amber-50 dark:bg-amber-500/10 text-amber-800 dark:text-amber-300 ring-amber-600/20',
    ];
@endphp

<span {{ $attributes->class("inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-xs font-medium whitespace-nowrap ring-1 ring-inset {$variants[$variant]}") }}>
    @if ($icon)<x-icon :name="$icon" class="size-3.5" />@endif
    {{ $slot }}
</span>
