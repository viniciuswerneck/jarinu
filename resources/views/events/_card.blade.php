<article class="group flex overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-slate-300 hover:shadow-md">
    <div class="flex w-20 shrink-0 flex-col items-center justify-center bg-brand-800 px-2 py-4 text-white">
        <span class="text-xs font-semibold uppercase tracking-wide text-brand-100">{{ $event->starts_at->locale('pt_BR')->translatedFormat('M') }}</span>
        <span class="text-3xl font-bold leading-none">{{ $event->starts_at->format('d') }}</span>
        <span class="mt-1 text-xs text-brand-100">{{ $event->starts_at->locale('pt_BR')->translatedFormat('D') }}</span>
    </div>
    <div class="min-w-0 flex-1 p-5">
        <div class="flex flex-wrap items-center gap-2">
            @if ($event->category)
                <span class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-700">{{ $event->category->name }}</span>
            @endif
            @if ($event->is_featured)
                <span class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-800 ring-1 ring-inset ring-amber-200">Destaque</span>
            @endif
        </div>
        <h3 class="mt-1 text-lg font-semibold text-slate-900">
            <a href="{{ route('events.show', $event) }}" class="hover:text-brand-800">{{ $event->title }}</a>
        </h3>
        <p class="mt-1 text-sm text-slate-600">{{ $event->dateLabel() }}</p>
        <p class="mt-1 truncate text-sm text-slate-500">{{ collect([$event->location_name, $event->neighborhood])->filter()->implode(' · ') }}</p>
        @if ($event->price_info)
            <p class="mt-2 text-sm font-semibold text-slate-800">{{ $event->price_info }}</p>
        @endif
    </div>
    @if ($event->imageUrl() && ! ($compact ?? false))
        <a href="{{ route('events.show', $event) }}" class="hidden w-40 shrink-0 bg-slate-100 sm:block">
            <img src="{{ $event->imageUrl() }}" alt="" loading="lazy" class="h-full w-full object-cover">
        </a>
    @endif
</article>
