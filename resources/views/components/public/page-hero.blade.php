@props(['eyebrow', 'title', 'description' => null, 'icon' => null])

<section class="relative overflow-hidden bg-gradient-to-b from-sun-50 via-cream to-brand-50">
    <div class="pointer-events-none absolute -right-16 -top-16 hidden h-64 w-64 rounded-full bg-sun-300/40 blur-2xl md:block" aria-hidden="true"></div>
    <div class="pointer-events-none absolute right-24 top-10 hidden h-24 w-24 rounded-full bg-sun-400/70 md:block" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 pb-24 pt-12 sm:px-6 sm:pb-28 sm:pt-16 lg:px-8">
        <div class="max-w-3xl">
            <p class="inline-flex items-center gap-2 rounded-full bg-white/80 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-clay-600 shadow-sm ring-1 ring-clay-100">
                @if ($icon)<x-icon :name="$icon" class="h-4 w-4" />@endif
                {{ $eyebrow }}
            </p>
            <h1 class="mt-5 text-4xl font-semibold text-brand-950 sm:text-5xl">{{ $title }}</h1>
            @if ($description)
                <p class="mt-4 max-w-2xl text-lg leading-8 text-slate-600">{{ $description }}</p>
            @endif
        </div>
        @isset($actions)
            <div class="mt-8">{{ $actions }}</div>
        @endisset
    </div>
    <x-public.hills tone="blend" class="absolute inset-x-0 bottom-0 h-16 sm:h-24" />
</section>
