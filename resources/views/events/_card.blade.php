@php($style = $event->category?->style() ?? \App\Support\CategoryStyle::for(null))

<article class="group flex overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-black/5 transition-[transform,box-shadow] duration-200 ease-out-strong hover:-translate-y-0.5 hover:shadow-lg active:scale-[0.98]">
    <div class="flex w-20 shrink-0 flex-col items-center justify-center {{ $style['bg'] }} px-2 py-4 text-white sm:w-24">
        <span class="text-xs font-bold uppercase tracking-wider text-white/80">{{ $event->starts_at->locale('pt_BR')->translatedFormat('M') }}</span>
        <span class="font-display text-4xl font-semibold leading-none">{{ $event->starts_at->format('d') }}</span>
        <span class="mt-1 text-xs text-white/80">{{ $event->starts_at->locale('pt_BR')->translatedFormat('D') }}</span>
    </div>
    <div class="min-w-0 flex-1 p-5 sm:p-6">
        <div class="flex flex-wrap items-center gap-2">
            @if ($event->category)
                <span class="inline-flex items-center gap-1.5 rounded-full {{ $style['soft'] }} px-2.5 py-1 text-xs font-semibold {{ $style['text'] }}"><x-icon :name="$style['icon']" class="h-3.5 w-3.5" />{{ $event->category->name }}</span>
            @endif
            @if ($event->is_featured)
                <span class="rounded-full bg-sun-400 px-2.5 py-1 text-xs font-bold text-brand-950">Destaque</span>
            @endif
        </div>
        <h3 class="mt-2 line-clamp-3 font-display text-xl font-semibold text-brand-950 [overflow-wrap:anywhere]">
            <a href="{{ route('events.show', $event) }}" class="hover:text-brand-700">{{ $event->title }}</a>
        </h3>
        <p class="mt-2 flex items-start gap-2 text-sm text-slate-600"><x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />{{ $event->dateLabel() }}</p>
        <p class="mt-1 flex min-w-0 items-start gap-2 text-sm text-slate-600"><x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" /><span class="line-clamp-2 min-w-0">{{ collect([$event->location_name, $event->neighborhood])->filter()->implode(' · ') }}</span></p>
        @if ($event->price_info)
            <p class="mt-3 line-clamp-2 text-sm font-semibold text-brand-700">{{ $event->price_info }}</p>
        @endif
    </div>
    @if ($event->imageUrl() && ! ($compact ?? false))
        <a href="{{ route('events.show', $event) }}" class="hidden w-48 shrink-0 overflow-hidden bg-slate-100 sm:block" tabindex="-1" aria-hidden="true">
            <img src="{{ $event->imageUrl() }}" alt="" loading="lazy" class="h-full w-full object-cover transition-transform duration-300 ease-out-strong group-hover:scale-[1.03]">
        </a>
    @endif
</article>
