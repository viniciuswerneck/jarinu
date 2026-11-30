@props(['eyebrow', 'title', 'href' => null, 'linkLabel' => 'Ver todos', 'dark' => false])

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div class="max-w-2xl">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] {{ $dark ? 'text-sun-300' : 'text-clay-600' }}">{{ $eyebrow }}</p>
        <h2 class="mt-2 text-3xl font-semibold sm:text-4xl {{ $dark ? 'text-white' : 'text-brand-950' }}">{{ $title }}</h2>
        @if ($slot->isNotEmpty())
            <p class="mt-3 text-base leading-7 {{ $dark ? 'text-brand-100' : 'text-slate-600' }}">{{ $slot }}</p>
        @endif
    </div>
    <div class="flex shrink-0 items-center gap-3">
        {{ $actions ?? '' }}
        @if ($href)
            <a href="{{ $href }}" class="press group inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-sm font-semibold transition {{ $dark ? 'text-white hover:bg-white/10' : 'text-brand-700 hover:bg-brand-50' }}">
                {{ $linkLabel }}
                <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-0.5" />
            </a>
        @endif
    </div>
</div>
