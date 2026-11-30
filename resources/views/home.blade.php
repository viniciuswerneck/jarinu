<x-public-layout>
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-sun-100 via-sun-50 to-brand-50">
        <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-sun-300/50 blur-3xl" aria-hidden="true"></div>
        <div class="hero-sun pointer-events-none absolute right-[12%] top-16 hidden h-40 w-40 rounded-full bg-gradient-to-br from-sun-300 to-sun-500 shadow-[0_0_120px_40px_rgba(242,179,61,0.35)] lg:block" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 pb-40 pt-14 sm:px-6 sm:pb-48 sm:pt-20 lg:px-8">
            <div class="hero-rise max-w-3xl">
                <p class="inline-flex items-center gap-2 rounded-full bg-white/80 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-clay-600 shadow-sm ring-1 ring-clay-100">
                    <x-icon name="sun" class="h-4 w-4" />
                    Bem-vindo a Jarinu
                </p>
                <h1 class="mt-6 text-5xl font-semibold leading-[1.05] text-brand-950 sm:text-6xl lg:text-7xl">
                    Tudo de Jarinu,<br>
                    <span class="relative inline-block text-brand-700">
                        em um só lugar.
                        <svg class="absolute -bottom-3 left-0 h-4 w-full text-sun-400" viewBox="0 0 300 12" preserveAspectRatio="none" aria-hidden="true"><path d="M2 9c60-7 130-8 296-3" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" /></svg>
                    </span>
                </h1>
                <p class="mt-8 max-w-2xl text-lg leading-8 text-slate-700">
                    Encontre comércios e serviços, descubra o que vai acontecer na cidade, compre e venda nos classificados e conheça a nossa história.
                </p>

                <form action="{{ route('guide.index') }}" method="GET" role="search" class="mt-10 max-w-2xl">
                    <label for="busca-portal" class="sr-only">O que você procura em Jarinu?</label>
                    <div class="flex items-center gap-2 rounded-full bg-white p-2 shadow-xl shadow-brand-900/10 ring-1 ring-brand-100">
                        <x-icon name="search" class="ml-3 h-5 w-5 shrink-0 text-brand-600" />
                        <input id="busca-portal" name="q" type="search" enterkeyhint="search" placeholder="Padaria, eletricista, pet shop..." class="min-w-0 flex-1 border-0 bg-transparent py-3 text-base text-slate-900 placeholder:text-slate-400 focus:ring-0" />
                        <button type="submit" class="shrink-0 rounded-full bg-brand-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">Buscar</button>
                    </div>
                </form>

                @if ($guideCategories->isNotEmpty())
                    <div class="mt-6 flex flex-wrap gap-2" aria-label="Atalhos do guia">
                        @foreach ($guideCategories as $category)
                            @php($style = $category->style())
                            <a href="{{ route('guide.index', ['categoria' => $category->slug]) }}" class="group inline-flex items-center gap-2 rounded-full bg-white/90 py-1.5 pl-1.5 pr-4 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-black/5 transition-[transform,box-shadow] duration-200 ease-out-strong hover:-translate-y-0.5 hover:shadow-md active:scale-[0.98]">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full {{ $style['bg'] }} text-white"><x-icon :name="$style['icon']" class="h-4 w-4" /></span>
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <x-public.hills tone="blend" class="absolute inset-x-0 bottom-0 h-28 sm:h-40" />
    </section>

    {{-- Números --}}
    @if ($statCards->isNotEmpty())
        <section class="relative z-10 -mt-16 sm:-mt-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <dl @class(['grid gap-4', 'sm:grid-cols-2' => $statCards->count() === 2, 'sm:grid-cols-3' => $statCards->count() === 3, 'sm:max-w-md' => $statCards->count() === 1])>
                    @foreach ($statCards as $stat)
                        <a href="{{ route($stat['route']) }}" class="group flex items-center gap-4 rounded-3xl bg-white p-5 shadow-lg shadow-brand-900/5 ring-1 ring-black/5 transition-[transform,box-shadow] duration-200 ease-out-strong hover:-translate-y-1 hover:shadow-xl active:scale-[0.98]">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl {{ $stat['tone'] }} text-white"><x-icon :name="$stat['icon']" class="h-7 w-7" /></span>
                            <span>
                                <dt class="sr-only">{{ $stat['label'] }}</dt>
                                <dd>
                                    <span class="block font-display text-3xl font-semibold text-brand-950">{{ number_format($stat['value'], 0, ',', '.') }}</span>
                                    <span class="block text-sm font-medium text-slate-600">{{ $stat['label'] }}</span>
                                </dd>
                            </span>
                        </a>
                    @endforeach
                </dl>
            </div>
        </section>
    @endif

    {{-- Agenda --}}
    @if ($events->isNotEmpty())
        <section id="agenda" class="py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <x-public.section-heading eyebrow="Agenda" title="O que vem por aí em Jarinu" :href="route('events.index')" link-label="Ver agenda completa">
                    Festas, feiras, cultura e esporte para você se programar.
                </x-public.section-heading>

                <div class="mt-10 grid gap-6 lg:grid-cols-3">
                    @foreach ($events as $event)
                        @include('events._tile', ['event' => $event])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Classificados --}}
    @if ($classifieds->isNotEmpty())
        <section id="classificados" class="relative overflow-hidden bg-sun-50 py-20 sm:py-24">
            <div class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-sun-200/60 blur-3xl" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <x-public.section-heading eyebrow="Classificados" title="Achados da vizinhança" :href="route('classifieds.index')">
                    Compre e venda direto com quem mora aqui.
                    <x-slot:actions>
                        <a href="{{ route('dashboard.classifieds.create') }}" class="press inline-flex items-center rounded-full bg-clay-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-clay-700/20 transition hover:bg-clay-600">Anunciar grátis</a>
                    </x-slot:actions>
                </x-public.section-heading>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($classifieds as $classified)
                        @include('classifieds._card', ['classified' => $classified])
                    @endforeach
                </div>
            </div>
        </section>
    @else
        <section id="classificados" class="pt-20 sm:pt-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-5 rounded-[2rem] bg-sun-100 px-8 py-8 ring-1 ring-sun-200 sm:flex-row sm:items-center sm:justify-between sm:px-12">
                    <div class="flex items-center gap-4">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-sun-500 text-white"><x-icon name="tag" class="h-7 w-7" /></span>
                        <div>
                            <h2 class="text-2xl font-semibold text-brand-950">Classificados de Jarinu</h2>
                            <p class="mt-1 text-slate-700">Venda o que você não usa mais, direto para quem mora aqui. É grátis.</p>
                        </div>
                    </div>
                    <a href="{{ route('dashboard.classifieds.create') }}" class="press inline-flex shrink-0 items-center justify-center rounded-full bg-clay-500 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-clay-600">Anunciar grátis</a>
                </div>
            </div>
        </section>
    @endif

    {{-- Novidades do comércio --}}
    <section id="guia" class="py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($posts->isNotEmpty())
                <x-public.section-heading eyebrow="Comércio local" title="Novidades de quem faz Jarinu" :href="route('guide.index')" link-label="Ver guia completo">
                    Promoções e avisos publicados pelas próprias empresas da cidade.
                </x-public.section-heading>

                <div class="mt-10 grid gap-6 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        @php($typeTone = ['promotion' => 'bg-clay-500', 'news' => 'bg-brand-600', 'notice' => 'bg-sun-500'][$post->type->value] ?? 'bg-brand-600')
                        <article class="relative flex flex-col overflow-hidden rounded-3xl bg-white p-7 shadow-sm ring-1 ring-black/5 transition-[transform,box-shadow] duration-200 ease-out-strong hover:-translate-y-1 hover:shadow-lg active:scale-[0.98]">
                            <div class="flex items-center justify-between gap-3">
                                <span class="rounded-full {{ $typeTone }} px-3 py-1 text-xs font-bold uppercase tracking-wide text-white">{{ $post->type->label() }}</span>
                                <span class="text-xs text-slate-500">{{ $post->published_at?->diffForHumans() }}</span>
                            </div>
                            <h3 class="mt-5 font-display text-xl font-semibold text-brand-950">{{ $post->title }}</h3>
                            <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-slate-600">{{ $post->body }}</p>
                            <a href="{{ route('guide.show', $post->business) }}" class="mt-6 inline-flex items-center gap-2 border-t border-slate-100 pt-4 text-sm font-semibold text-brand-700 hover:text-brand-800">
                                <x-icon name="store" class="h-4 w-4" />
                                {{ $post->business->name }}
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif

            <div class="{{ $posts->isNotEmpty() ? 'mt-12' : '' }} relative overflow-hidden rounded-[2rem] bg-brand-700 px-8 py-10 text-white sm:px-12">
                <div class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full bg-sun-400/80" aria-hidden="true"></div>
                <x-public.hills tone="dark" class="absolute inset-x-0 bottom-0 h-16 opacity-60" />
                <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div class="max-w-xl">
                        <p class="inline-flex rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-sun-200">Grátis para comércios</p>
                        <h2 class="mt-3 text-3xl font-semibold text-white">Tem um negócio em Jarinu?</h2>
                        <p class="mt-3 text-brand-50">Cadastre sua empresa grátis no guia, reivindique seu perfil, atualize contatos e horários e apareça para quem procura na cidade.</p>
                    </div>
                    <div class="flex shrink-0 flex-col gap-3 sm:items-end">
                        <a href="{{ route('businesses.register.create') }}" class="press inline-flex items-center justify-center rounded-full bg-sun-400 px-6 py-3 text-sm font-bold text-brand-950 shadow-lg transition hover:bg-sun-300">Cadastrar minha empresa grátis</a>
                        <a href="{{ route('guide.index') }}" class="inline-flex items-center justify-center rounded-full px-6 py-3 text-sm font-semibold text-white ring-1 ring-white/25 transition hover:bg-white/10">Já está no guia? Encontrar empresa</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- História --}}
    @if ($historyPages->isNotEmpty())
        <section id="historia" class="bg-clay-50 py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <x-public.section-heading eyebrow="Nossa história" title="Conheça a história de Jarinu" :href="route('history.index')" link-label="Ver todas as páginas">
                    A origem da cidade, seus marcos e os lugares que guardam a memória da comunidade.
                </x-public.section-heading>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($historyPages as $page)
                        <a href="{{ $page->url() }}" class="group overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-black/5 transition-[transform,box-shadow] duration-200 ease-out-strong hover:-translate-y-1 hover:shadow-lg active:scale-[0.98]">
                            @if ($page->coverImageUrl())
                                <div class=" aspect-[16/10] overflow-hidden bg-clay-100">
                                    <img src="{{ $page->coverImageUrl() }}" alt="" loading="lazy" class="h-full w-full object-cover transition-transform duration-300 ease-out-strong group-hover:scale-[1.03]">
                                </div>
                            @else
                                <div class="relative h-24 overflow-hidden bg-gradient-to-br from-clay-400 to-sun-400" aria-hidden="true">
                                    <div class="absolute -right-6 -top-6 h-20 w-20 rounded-full bg-sun-200/70"></div>
                                    <x-icon name="book" class="absolute bottom-3 left-6 h-9 w-9 text-white/90" />
                                    <x-public.hills tone="light" class="absolute inset-x-0 bottom-0 h-8 opacity-70" />
                                </div>
                            @endif
                            <div class="p-6">
                                <h3 class="font-display text-xl font-semibold text-brand-950 group-hover:text-brand-700">{{ $page->title }}</h3>
                                @if ($page->summary)
                                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $page->summary }}</p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-public-layout>
