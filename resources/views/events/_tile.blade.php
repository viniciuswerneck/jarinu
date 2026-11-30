@php($style = $event->category?->style() ?? \App\Support\CategoryStyle::for(null))

<a href="{{ route('events.show', $event) }}" class="group flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-black/5 transition-[transform,box-shadow] duration-200 ease-out-strong hover:-translate-y-1 hover:shadow-xl active:scale-[0.98]">
    <div class="relative aspect-[16/10] overflow-hidden bg-gradient-to-br {{ $style['bar'] }}">
        @if ($event->imageUrl())
            <img src="{{ $event->imageUrl() }}" alt="" loading="lazy" class="h-full w-full object-cover transition-transform duration-300 ease-out-strong group-hover:scale-[1.03]">
        @else
            <x-icon :name="$style['icon']" class="absolute bottom-4 right-4 h-16 w-16 text-white/40" />
        @endif
        <div class="absolute left-4 top-4 flex flex-col items-center rounded-2xl bg-white px-3 py-2 text-center shadow-lg">
            <span class="text-[0.65rem] font-bold uppercase tracking-wider {{ $style['text'] }}">{{ $event->starts_at->locale('pt_BR')->translatedFormat('M') }}</span>
            <span class="font-display text-2xl font-semibold leading-none text-brand-950">{{ $event->starts_at->format('d') }}</span>
        </div>
        @if ($event->is_featured)
            <span class="absolute right-4 top-4 rounded-full bg-sun-400 px-3 py-1 text-xs font-bold text-brand-950 shadow">Destaque</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-6">
        @if ($event->category)
            <span class="inline-flex w-fit items-center gap-1.5 rounded-full {{ $style['soft'] }} px-2.5 py-1 text-xs font-semibold {{ $style['text'] }}">
                <x-icon :name="$style['icon']" class="h-3.5 w-3.5" />{{ $event->category->name }}
            </span>
        @endif
        <h3 class="mt-3 line-clamp-3 font-display text-xl font-semibold leading-snug text-brand-950 group-hover:text-brand-700" title="{{ $event->title }}">{{ $event->title }}</h3>
        <p class="mt-3 flex items-start gap-2 text-sm text-slate-600"><x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />{{ $event->dateLabel() }}</p>
        <p class="mt-1.5 flex min-w-0 items-start gap-2 text-sm text-slate-600"><x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" /><span class="line-clamp-2 min-w-0">{{ collect([$event->location_name, $event->neighborhood])->filter()->implode(' · ') }}</span></p>
        @if ($event->price_info)
            <p class="mt-auto line-clamp-2 pt-4 text-sm font-semibold text-brand-700">{{ $event->price_info }}</p>
        @endif
    </div>
</a>
