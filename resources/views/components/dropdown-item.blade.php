@props(['icon' => null, 'href' => null, 'danger' => false, 'type' => 'button'])

@php
    $classes = 'flex w-full items-center gap-2.5 rounded-lg px-2.5 py-2 text-left text-sm font-medium transition-colors focus:outline-none '
        .($danger ? 'text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 focus:bg-red-50 dark:focus:bg-red-500/10' : 'text-ink hover:bg-slate-50 focus:bg-slate-50');
@endphp

@if ($href)
    <a href="{{ $href }}" role="menuitem" {{ $attributes->class($classes) }}>
        @if ($icon)<x-icon :name="$icon" @class(['size-4', 'text-slate-400' => ! $danger]) />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" role="menuitem" {{ $attributes->class($classes) }}>
        @if ($icon)<x-icon :name="$icon" @class(['size-4', 'text-slate-400' => ! $danger]) />@endif
        {{ $slot }}
    </button>
@endif
