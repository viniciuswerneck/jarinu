@props(['type', 'label', 'href' => null, 'action' => null, 'confirm' => null])

@php
    $icon = ['view' => 'eye', 'edit' => 'pencil-square', 'delete' => 'trash'][$type];
    $classes = 'inline-flex h-9 w-9 items-center justify-center rounded-md ring-1 ring-inset transition focus-visible:outline-none focus-visible:ring-2 '.match ($type) {
        'delete' => 'text-red-600 ring-red-200 hover:bg-red-50 focus-visible:ring-red-500',
        'edit' => 'text-brand-700 ring-slate-200 hover:bg-brand-50 focus-visible:ring-brand-500',
        default => 'text-slate-600 ring-slate-200 hover:bg-slate-100 focus-visible:ring-brand-500',
    };
@endphp

@if ($type === 'delete')
    <form method="POST" action="{{ $action }}" @if ($confirm) onsubmit="return confirm('{{ $confirm }}')" @endif class="inline-flex">
        @csrf
        @method('DELETE')
        {{ $slot }}
        <button type="submit" title="{{ $label }}" aria-label="{{ $label }}" {{ $attributes->merge(['class' => $classes]) }}>
            <x-admin.icon :name="$icon" class="h-5 w-5" />
        </button>
    </form>
@else
    <a href="{{ $href }}" title="{{ $label }}" aria-label="{{ $label }}" {{ $attributes->merge(['class' => $classes]) }}>
        <x-admin.icon :name="$icon" class="h-5 w-5" />
    </a>
@endif
