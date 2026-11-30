<x-public-layout>
    @php($arrow = '<svg class="ml-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>')

    {{-- Hero --}}
    <section class="relative overflow-hidden border-b border-slate-200 bg-white">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(79,133,129,0.12),_transparent_45%),radial-gradient(circle_at_bottom_left,_rgba(15,23,42,0.04),_transparent_40%)]"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8 lg:py-24">
            <div class="max-w-3xl">
                <p class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-brand-800">
                    O portal da comunidade
                </p>
                <h1 class="mt-6 text-4xl font-bold tracking-tight text-slate-950 sm:text-5xl lg:text-6xl">
                    Tudo o que você precisa de Jarinu, em um só lugar.
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                    Encontre comércios e serviços, acompanhe a agenda da cidade, descubra classificados e conheça a história de Jarinu.
                </p>

                <form action="{{ route('guide.index') }}" method="GET" role="search" class="mt-10 max-w-2xl">
                    <label for="busca-portal" class="sr-only">O que você procura em Jarinu?</label>
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative flex-1">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                            </div>
                            <input id="busca-portal" name="q" type="search" placeholder="O que você procura em Jarinu?" class="block w-full rounded-xl border-slate-300 bg-white py-3.5 pl-11 pr-4 text-base text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-brand-500 focus:ring-brand-500" />
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-brand-800 px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">
                            Buscar no guia
                        </button>
                    </div>
                </form>

                @if ($guideCategories->isNotEmpty())
                    <div class="mt-6 flex flex-wrap gap-2" aria-label="Atalhos do guia">
                        @foreach ($guideCategories as $category)
                            <a href="{{ route('guide.index', ['categoria' => $category->slug]) }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 shadow-sm transition hover:border-brand-300 hover:text-brand-800">
                                {{ $category->name }}
                                <span class="text-xs text-slate-400">{{ $category->businesses_count }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <dl class="mt-14 grid gap-4 sm:grid-cols-3">
                @foreach ([
                    ['route' => 'guide.index', 'value' => $stats['businesses'], 'label' => 'comércios e serviços no guia'],
                    ['route' => 'events.index', 'value' => $stats['events'], 'label' => $stats['events'] === 1 ? 'evento programado' : 'eventos programados'],
                    ['route' => 'classifieds.index', 'value' => $stats['classifieds'], 'label' => $stats['classifieds'] === 1 ? 'anúncio nos classificados' : 'anúncios nos classificados'],
                ] as $stat)
                    <a href="{{ route($stat['route']) }}" class="rounded-2xl border border-slate-200 bg-white/80 p-5 shadow-sm transition hover:border-brand-200 hover:shadow-md">
                        <dt class="sr-only">{{ $stat['label'] }}</dt>
                        <dd>
                            <span class="block text-3xl font-bold tracking-tight text-slate-950">{{ number_format($stat['value'], 0, ',', '.') }}</span>
                            <span class="mt-1 block text-sm font-medium text-slate-600">{{ $stat['label'] }}</span>
                        </dd>
                    </a>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- Agenda --}}
    <section id="agenda" class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Agenda</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-950">Próximos eventos em Jarinu</h2>
                </div>
                <a href="{{ route('events.index') }}" class="inline-flex items-center text-sm font-semibold text-brand-700 hover:text-brand-800">Ver agenda completa {!! $arrow !!}</a>
            </div>

            @if ($events->isEmpty())
                <div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-600">Nenhum evento programado no momento. Volte em breve!</div>
            @else
                <div class="mt-8 grid gap-4 lg:grid-cols-3">
                    @foreach ($events as $event)
                        @include('events._card', ['event' => $event, 'compact' => true])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Classificados --}}
    <section id="classificados" class="border-y border-slate-200 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Classificados</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-950">Anúncios recentes da comunidade</h2>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('dashboard.classifieds.create') }}" class="inline-flex items-center rounded-lg bg-brand-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">Anunciar grátis</a>
                    <a href="{{ route('classifieds.index') }}" class="inline-flex items-center text-sm font-semibold text-brand-700 hover:text-brand-800">Ver todos {!! $arrow !!}</a>
                </div>
            </div>

            @if ($classifieds->isEmpty())
                <div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-600">Ainda não há anúncios publicados. Que tal ser o primeiro?</div>
            @else
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($classifieds as $classified)
                        <a href="{{ route('classifieds.show', $classified) }}" class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-slate-300 hover:shadow-md">
                            <div class="aspect-[4/3] bg-slate-100">
                                @if ($classified->coverImage)
                                    <img src="{{ $classified->coverImage->url() }}" alt="" loading="lazy" class="h-full w-full object-cover">
                                @endif
                            </div>
                            <div class="flex flex-1 flex-col p-4">
                                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-700">{{ $classified->category?->name }}</p>
                                <h3 class="mt-1 line-clamp-2 text-sm font-semibold text-slate-900 group-hover:text-brand-800">{{ $classified->title }}</h3>
                                <p class="mt-auto pt-3 text-base font-bold text-slate-950">{{ $classified->formattedPrice() }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Novidades do comércio --}}
    @if ($posts->isNotEmpty())
        <section id="guia" class="py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Guia</p>
                        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-950">Novidades do comércio local</h2>
                    </div>
                    <a href="{{ route('guide.index') }}" class="inline-flex items-center text-sm font-semibold text-brand-700 hover:text-brand-800">Ver guia completo {!! $arrow !!}</a>
                </div>

                <div class="mt-8 grid gap-6 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <div class="flex items-center justify-between gap-3">
                                <span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-800">{{ $post->type->label() }}</span>
                                <span class="text-xs text-slate-500">{{ $post->published_at?->diffForHumans() }}</span>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">{{ $post->title }}</h3>
                            <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-slate-600">{{ $post->body }}</p>
                            <a href="{{ route('guide.show', $post->business) }}" class="mt-5 inline-flex items-center text-sm font-semibold text-brand-700 hover:text-brand-800">{{ $post->business->name }} {!! $arrow !!}</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @else
        <section id="guia" class="py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-6 rounded-2xl border border-slate-200 bg-white p-8 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight text-slate-950">Tem um comércio em Jarinu?</h2>
                        <p class="mt-2 text-sm text-slate-600">Reivindique o perfil da sua empresa no guia para atualizar os dados e publicar novidades.</p>
                    </div>
                    <a href="{{ route('guide.index') }}" class="inline-flex shrink-0 items-center rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">Encontrar minha empresa</a>
                </div>
            </div>
        </section>
    @endif

    {{-- História --}}
    <section id="historia" class="border-t border-slate-200 bg-brand-950 py-16 text-white sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-200">História</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-white">Conheça a história de Jarinu</h2>
                    <p class="mt-4 text-base leading-7 text-brand-100">A origem da cidade, seus marcos e os lugares que fazem parte da memória da comunidade.</p>
                </div>
                <a href="{{ route('history.index') }}" class="inline-flex items-center text-sm font-semibold text-white hover:text-brand-100">Ver todas as páginas {!! $arrow !!}</a>
            </div>

            @if ($historyPages->isNotEmpty())
                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    @foreach ($historyPages as $page)
                        <a href="{{ $page->url() }}" class="group overflow-hidden rounded-2xl border border-white/10 bg-white/5 transition hover:bg-white/10">
                            @if ($page->coverImageUrl())
                                <img src="{{ $page->coverImageUrl() }}" alt="" loading="lazy" class="aspect-[16/9] w-full object-cover opacity-90 group-hover:opacity-100">
                            @endif
                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-white">{{ $page->title }}</h3>
                                @if ($page->summary)
                                    <p class="mt-2 text-sm leading-6 text-brand-100/80">{{ $page->summary }}</p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-public-layout>
