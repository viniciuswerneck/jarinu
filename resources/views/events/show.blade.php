<x-public-layout>
    <x-slot:title>{{ $event->title }} · Agenda</x-slot:title>

    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <nav class="text-sm text-slate-500" aria-label="Navegação estrutural">
                <a href="{{ route('events.index') }}" class="font-medium text-brand-700 hover:text-brand-800">Agenda</a>
                @if ($event->category)
                    <span aria-hidden="true"> / </span>
                    <a href="{{ route('events.index', ['categoria' => $event->category->slug]) }}" class="hover:text-slate-700">{{ $event->category->name }}</a>
                @endif
            </nav>

            @unless ($event->is_published)
                <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900"><strong>Rascunho.</strong> Só administradores veem este evento.</div>
            @endunless
            @if ($event->isPast())
                <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">Este evento já aconteceu.</div>
            @endif

            @if ($event->imageUrl())
                <div class="mt-6 aspect-[21/9] overflow-hidden rounded-2xl bg-slate-100">
                    <img src="{{ $event->imageUrl() }}" alt="" class="h-full w-full object-cover">
                </div>
            @endif

            <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_340px]">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">{{ $event->title }}</h1>
                    <div class="mt-6 whitespace-pre-line text-base leading-8 text-slate-700">{{ $event->description }}</div>
                </div>

                <aside class="space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <dl class="space-y-4 text-sm">
                            <div>
                                <dt class="font-semibold text-slate-900">Quando</dt>
                                <dd class="mt-1 text-slate-600">{{ $event->dateLabel() }}</dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-slate-900">Onde</dt>
                                <dd class="mt-1 text-slate-600">
                                    {{ $event->location_name }}
                                    @if ($event->address || $event->neighborhood)
                                        <br>{{ collect([$event->address, $event->neighborhood])->filter()->implode(' · ') }}
                                    @endif
                                    <br><a href="{{ $event->mapUrl() }}" target="_blank" rel="noopener noreferrer" class="font-medium text-brand-700 hover:text-brand-800">Ver no mapa</a>
                                </dd>
                            </div>
                            @if ($event->price_info)
                                <div>
                                    <dt class="font-semibold text-slate-900">Entrada</dt>
                                    <dd class="mt-1 text-slate-600">{{ $event->price_info }}</dd>
                                </div>
                            @endif
                            @if ($event->organizer || $event->contact)
                                <div>
                                    <dt class="font-semibold text-slate-900">Organização</dt>
                                    <dd class="mt-1 text-slate-600">{{ collect([$event->organizer, $event->contact])->filter()->implode(' · ') }}</dd>
                                </div>
                            @endif
                        </dl>

                        <div class="mt-6 space-y-3">
                            @if ($event->is_published && ! $event->isPast())
                                <a href="{{ route('events.ics', $event) }}" class="flex w-full items-center justify-center rounded-lg bg-brand-800 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">Adicionar ao calendário</a>
                            @endif
                            @if ($event->linkUrl())
                                <a href="{{ $event->linkUrl() }}" target="_blank" rel="noopener noreferrer" class="flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-50">Mais informações</a>
                            @endif
                        </div>
                    </div>
                </aside>
            </div>

            @if ($related->isNotEmpty())
                <div class="mt-14">
                    <h2 class="text-lg font-semibold text-slate-900">Próximos eventos</h2>
                    <div class="mt-4 space-y-4">
                        @foreach ($related as $item)
                            @include('events._card', ['event' => $item])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-public-layout>
