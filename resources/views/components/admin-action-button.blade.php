@props([
    'icon',
    'label',
    'variant' => 'view',
    'type' => 'button',
])

@php
    $tone = match ($variant) {
        'edit' => 'border-gold-200 bg-gold-50 text-gold-700 hover:border-gold-300 hover:bg-gold-100 focus-visible:ring-gold-500/40',
        'delete' => 'border-accent-200 bg-accent-50 text-accent-600 hover:border-accent-300 hover:bg-accent-100 focus-visible:ring-accent-500/40',
        default => 'border-brand-200 bg-brand-50 text-brand-700 hover:border-brand-300 hover:bg-brand-100 focus-visible:ring-brand-500/40',
    };
@endphp

<button
    type="{{ $type }}"
    title="{{ $label }}"
    aria-label="{{ $label }}"
    {{ $attributes->merge(['class' => "grid size-10 shrink-0 place-items-center rounded-xl border shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 {$tone}"]) }}
>
    <x-icon :name="$icon" class="size-5" />
</button>
