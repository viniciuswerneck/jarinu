@php($style = $classified->category?->style() ?? \App\Support\CategoryStyle::for(null))

<a href="{{ route('classifieds.show', $classified) }}" class="group flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-black/5 transition-[transform,box-shadow] duration-200 ease-out-strong hover:-translate-y-1 hover:shadow-xl active:scale-[0.98]">
    <div class="relative aspect-[4/3] overflow-hidden {{ $style['soft'] }}">
        @if ($classified->coverImage)
            <img src="{{ $classified->coverImage->url() }}" alt="" loading="lazy" class="h-full w-full object-cover transition-transform duration-300 ease-out-strong group-hover:scale-[1.03]">
        @else
            <div class="flex h-full w-full items-center justify-center {{ $style['text'] }} opacity-60"><x-icon :name="$style['icon']" class="h-14 w-14" /></div>
        @endif
        <span class="absolute bottom-3 left-3 rounded-full bg-white/95 px-3 py-1 font-display text-lg font-semibold text-brand-950 shadow">{{ $classified->formattedPrice() }}</span>
    </div>
    <div class="flex flex-1 flex-col p-5">
        @if ($classified->category)
            <span class="inline-flex w-fit items-center gap-1.5 text-xs font-semibold {{ $style['text'] }}"><x-icon :name="$style['icon']" class="h-3.5 w-3.5" />{{ $classified->category->name }}</span>
        @endif
        <h3 class="mt-2 line-clamp-2 font-semibold text-slate-900 group-hover:text-brand-700">{{ $classified->title }}</h3>
        @php($place = collect([$classified->neighborhood, $classified->city])->filter()->implode(', '))
        <p class="mt-auto flex min-w-0 items-center gap-1.5 pt-4 text-xs text-slate-500" title="{{ $place }}">
            <x-icon name="map-pin" class="h-3.5 w-3.5 shrink-0" />
            <span class="min-w-0 truncate">{{ $place }}</span>
            @if ($classified->published_at)
                <span class="shrink-0">· {{ $classified->published_at->diffForHumans(short: true) }}</span>
            @endif
        </p>
    </div>
</a>
