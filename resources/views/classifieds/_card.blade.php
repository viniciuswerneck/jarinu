@php($style = $classified->category?->style() ?? \App\Support\CategoryStyle::for(null))

<a href="{{ route('classifieds.show', $classified) }}" class="group flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-black/5 transition hover:-translate-y-1 hover:shadow-xl">
    <div class="relative aspect-[4/3] overflow-hidden {{ $style['soft'] }}">
        @if ($classified->coverImage)
            <img src="{{ $classified->coverImage->url() }}" alt="" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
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
        <p class="mt-auto flex items-center gap-1.5 pt-4 text-xs text-slate-500">
            <x-icon name="map-pin" class="h-3.5 w-3.5" />
            {{ collect([$classified->neighborhood, $classified->city])->filter()->implode(', ') }}@if ($classified->published_at) · {{ $classified->published_at->diffForHumans() }}@endif
        </p>
    </div>
</a>
