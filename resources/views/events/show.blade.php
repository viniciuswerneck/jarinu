<x-public-layout>
    <x-slot:title>{{ $event->title }} · Agenda</x-slot:title>
    <x-slot:description>{{ $event->starts_at->format('d/m/Y') }} em Jarinu. {{ $event->summary ?? $event->description }}</x-slot:description>

    @php($style = $event->category?->style() ?? \App\Support\CategoryStyle::for(null))

    <section class="relative overflow-hidden bg-gradient-to-br {{ $style['bar'] }}">
        @if ($event->imageUrl())
            <img src="{{ $event->imageUrl() }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-30 mix-blend-luminosity">
        @endif
        <div class="relative mx-auto max-w-6xl px-4 pb-24 pt-8 sm:px-6 sm:pb-28 lg:px-8">
            <nav class="flex min-w-0 items-center gap-2 text-sm text-white/80" aria-label="Navegação estrutural">
                <a href="{{ route('events.index') }}" class="shrink-0 font-semibold hover:text-white">Agenda</a>
                @if ($event->category)
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('events.index', ['categoria' => $event->category->slug]) }}" class="min-w-0 truncate hover:text-white">{{ $event->category->name }}</a>
                @endif
            </nav>

            <div class="mt-8 flex flex-col gap-6 sm:flex-row sm:items-end">
                <div class="flex w-24 shrink-0 flex-col items-center rounded-3xl bg-white px-3 py-4 text-center shadow-xl">
                    <span class="text-xs font-bold uppercase tracking-wider {{ $style['text'] }}">{{ $event->starts_at->locale('pt_BR')->translatedFormat('M') }}</span>
                    <span class="font-display text-5xl font-semibold leading-none text-brand-950">{{ $event->starts_at->format('d') }}</span>
                    <span class="mt-1 text-xs text-slate-500">{{ $event->starts_at->locale('pt_BR')->translatedFormat('D') }}</span>
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap gap-2">
                        @if ($event->category)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white"><x-icon :name="$style['icon']" class="h-3.5 w-3.5" />{{ $event->category->name }}</span>
                        @endif
                        @if ($event->is_featured)
                            <span class="rounded-full bg-sun-400 px-3 py-1 text-xs font-bold text-brand-950">Destaque</span>
                        @endif
                    </div>
                    <h1 class="mt-3 text-4xl font-semibold leading-tight text-white [overflow-wrap:anywhere] sm:text-5xl">{{ $event->title }}</h1>
                </div>
            </div>
        </div>
        <x-public.hills tone="blend" class="absolute inset-x-0 bottom-0 h-14 sm:h-20" />
    </section>

    <section class="pb-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @unless ($event->is_published)
                <div class="mb-6 rounded-2xl bg-sun-100 px-5 py-4 text-sm text-sun-900 ring-1 ring-sun-200"><strong>Rascunho.</strong> Só administradores veem este evento.</div>
            @endunless
            @if ($event->isPast())
                <div class="mb-6 rounded-2xl bg-white px-5 py-4 text-sm text-slate-700 ring-1 ring-black/5">Este evento já aconteceu.</div>
            @endif

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_360px]">
                <div class="min-w-0 self-start rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5 sm:p-8">
                    <h2 class="text-2xl font-semibold text-brand-950">Sobre o evento</h2>
                    <div class="mt-4 whitespace-pre-line leading-8 text-slate-700 [overflow-wrap:anywhere]">{{ $event->description }}</div>
                </div>

                <aside class="relative z-10 min-w-0 space-y-6 lg:-mt-6">
                    <div class="rounded-3xl bg-white p-6 shadow-lg shadow-brand-900/5 ring-1 ring-black/5">
                        <dl class="space-y-5 text-sm">
                            <div class="flex gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-sun-50 text-sun-600"><x-icon name="clock" class="h-5 w-5" /></span>
                                <div class="min-w-0">
                                    <dt class="font-semibold text-brand-950">Quando</dt>
                                    <dd class="mt-0.5 text-slate-600">{{ $event->dateLabel() }}</dd>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-clay-50 text-clay-600"><x-icon name="map-pin" class="h-5 w-5" /></span>
                                <div class="min-w-0">
                                    <dt class="font-semibold text-brand-950">Onde</dt>
                                    <dd class="mt-0.5 text-slate-600">
                                        {{ $event->location_name }}
                                        @if ($event->address || $event->neighborhood)
                                            <span class="block">{{ collect([$event->address, $event->neighborhood])->filter()->implode(' · ') }}</span>
                                        @endif
                                        <a href="{{ $event->mapUrl() }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex items-center gap-1 font-semibold text-brand-700 hover:text-brand-800">Ver no mapa <x-icon name="arrow-right" class="h-4 w-4" /></a>
                                    </dd>
                                </div>
                            </div>
                            @if ($event->price_info)
                                <div class="flex gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-700"><x-icon name="tag" class="h-5 w-5" /></span>
                                    <div class="min-w-0">
                                        <dt class="font-semibold text-brand-950">Entrada</dt>
                                        <dd class="mt-0.5 text-slate-600">{{ $event->price_info }}</dd>
                                    </div>
                                </div>
                            @endif
                            @if ($event->organizer || $event->contact)
                                <div class="flex gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-700"><x-icon name="users" class="h-5 w-5" /></span>
                                    <div class="min-w-0">
                                        <dt class="font-semibold text-brand-950">Organização</dt>
                                        <dd class="mt-0.5 text-slate-600">{{ collect([$event->organizer, $event->contact])->filter()->implode(' · ') }}</dd>
                                    </div>
                                </div>
                            @endif
                        </dl>

                        <div class="mt-6 space-y-3">
                            @if ($event->is_published && ! $event->isPast())
                                <a href="{{ route('events.ics', $event) }}" class="press flex w-full items-center justify-center gap-2 rounded-full bg-brand-700 px-5 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-brand-800"><x-icon name="calendar" class="h-5 w-5" />Adicionar ao calendário</a>
                            @endif
                            @if ($event->linkUrl())
                                <a href="{{ $event->linkUrl() }}" target="_blank" rel="noopener noreferrer" class="press flex w-full items-center justify-center gap-2 rounded-full bg-cream px-5 py-3.5 text-sm font-semibold text-brand-900 ring-1 ring-brand-100 hover:bg-brand-50"><x-icon name="globe" class="h-5 w-5" />Mais informações</a>
                            @endif
                        </div>
                    </div>
                </aside>
            </div>

            @if ($related->isNotEmpty())
                <div class="mt-16">
                    <x-public.section-heading eyebrow="Agenda" title="Próximos eventos" :href="route('events.index')" link-label="Ver agenda completa" />
                    <div class="mt-8 grid gap-6 lg:grid-cols-3">
                        @foreach ($related as $item)
                            @include('events._tile', ['event' => $item])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-public-layout>
