{{-- A tinted square showing a category's icon in the category's colour. --}}
@props(['category', 'size' => 'md'])

@php
    $boxes = ['sm' => 'size-9 rounded-lg', 'md' => 'size-10 rounded-lg', 'lg' => 'size-12 rounded-xl'];
    $icons = ['sm' => 'size-4', 'md' => 'size-5', 'lg' => 'size-6'];
@endphp

<span {{ $attributes->class("inline-flex shrink-0 items-center justify-center {$boxes[$size]} bg-[color-mix(in_oklab,var(--category-color)_10%,transparent)] text-[color-mix(in_oklab,var(--category-color)_82%,black)] dark:bg-[color-mix(in_oklab,var(--category-color)_18%,transparent)] dark:text-[color-mix(in_oklab,var(--category-color)_70%,white)]") }}
    style="--category-color: {{ $category['color'] }}">
    <x-icon :name="$category['icon']" class="{{ $icons[$size] }}" />
</span>
