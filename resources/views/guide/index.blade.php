<x-public-layout>
    <x-slot:title>Guia de comércios e serviços</x-slot:title>

    <x-public.page-hero eyebrow="Guia" icon="store" title="Comércios e serviços de Jarinu" description="Encontre empresas, profissionais e serviços da cidade, com contato, endereço e horário. Tem um negócio? Cadastre-se grátis.">
        <x-slot:actions>
            <form method="GET" action="{{ route('guide.index') }}" class="flex max-w-3xl flex-col gap-2 rounded-3xl bg-white p-2 shadow-xl shadow-brand-900/10 ring-1 ring-brand-100 sm:flex-row sm:items-center sm:rounded-full">
                <label for="q" class="sr-only">Busca</label>
                <div class="flex flex-1 items-center">
                    <x-icon name="search" class="ml-3 h-5 w-5 shrink-0 text-brand-600" />
                    <input id="q" name="q" type="search" enterkeyhint="search" value="{{ $search }}" placeholder="Nome, serviço ou bairro" class="min-w-0 flex-1 border-0 bg-transparent py-3 text-base focus:ring-0" />
                </div>
                <label for="categoria" class="sr-only">Categoria</label>
                <select id="categoria" name="categoria" class="rounded-full border-0 bg-cream py-3 pl-4 pr-10 text-base sm:text-sm font-medium text-slate-700 focus:ring-2 focus:ring-brand-500">
                    <option value="">Todas as categorias</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-full bg-brand-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-800">Buscar</button>
            </form>
            @if ($search !== '' || $categorySlug !== '')
                <a href="{{ route('guide.index') }}" class="mt-3 inline-flex text-sm font-semibold text-brand-700 hover:text-brand-800">Limpar filtros</a>
            @endif
            <div class="mt-6 flex flex-wrap gap-2">
                @foreach ($categories->take(10) as $category)
                    @php($style = $category->style())
                    <a href="{{ route('guide.index', ['categoria' => $category->slug]) }}" class="{{ $categorySlug === $category->slug ? $style['bg'].' text-white' : 'bg-white/90 text-slate-700 ring-1 ring-black/5 hover:bg-white' }} inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold transition"><x-fa :name="$style['icon']" class="h-3.5 w-3.5" />{{ $category->name }}</a>
                @endforeach
                <a href="{{ route('businesses.register.create') }}" class="press inline-flex items-center gap-1.5 rounded-full bg-sun-400 px-3.5 py-1.5 text-xs font-bold text-brand-950 transition hover:bg-sun-300">+ Cadastrar minha empresa grátis</a>
            </div>
        </x-slot:actions>
    </x-public.page-hero>

    <section class="py-12 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="flash-in mb-8 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif
            @if ($businesses->isEmpty())
                <div class="rounded-3xl border-2 border-dashed border-brand-200 bg-white/70 p-10 text-center">
                    <h2 class="text-lg font-semibold text-slate-900">Nenhuma empresa encontrada</h2>
                    <p class="mt-2 text-sm text-slate-600">Tente ajustar a busca ou escolher outra categoria.</p>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($businesses as $business)
                        @php($style = $business->category?->style() ?? \App\Support\CategoryStyle::for(null))
                        @php($openingStatus = $business->openingStatus())
                        @php($logoUrl = $business->logoUrl())
                        <article class="group relative flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-black/5 transition-[transform,box-shadow] duration-200 ease-out-strong hover:-translate-y-1 hover:shadow-xl active:scale-[0.98]">
                            <div class="h-2 bg-gradient-to-r {{ $style['bar'] }}"></div>
                            <div class="flex flex-1 flex-col p-6">
                                <div class="flex items-start gap-4">
                                    @if ($logoUrl)
                                        <img src="{{ $logoUrl }}" alt="{{ $business->name }}" class="h-12 w-12 shrink-0 rounded-2xl object-cover ring-1 ring-black/5">
                                    @else
                                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $style['soft'] }} {{ $style['text'] }}"><x-fa :name="$style['icon']" class="h-6 w-6" /></span>
                                    @endif
                                    <div class="min-w-0">
                                        @if ($business->category)
                                            <p class="text-xs font-semibold uppercase tracking-[0.14em] {{ $style['text'] }}">{{ $business->category->name }}</p>
                                        @endif
                                        <h2 class="mt-1 font-display text-xl font-semibold leading-snug text-brand-950">
                                            <a href="{{ route('guide.show', $business) }}" class="after:absolute after:inset-0 group-hover:text-brand-700">{{ $business->name }}</a>
                                        </h2>
                                        @if ($openingStatus['state'] !== 'unknown')
                                            <span @class([
                                                'mt-2 inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold',
                                                'bg-emerald-100 text-emerald-800' => $openingStatus['is_open'],
                                                'bg-slate-100 text-slate-600' => ! $openingStatus['is_open'],
                                            ])>{{ $openingStatus['is_open'] ? 'Aberto agora' : 'Fechado' }}</span>
                                        @endif
                                    </div>
                                </div>

                                @if ($business->description)
                                    <p class="mt-4 line-clamp-2 text-sm leading-6 text-slate-600">{{ $business->description }}</p>
                                @endif

                                <div class="mt-auto space-y-1.5 pt-5 text-sm text-slate-600">
                                    @if ($business->neighborhood || $business->address)
                                        <p class="flex items-start gap-2"><x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" /><span class="truncate">{{ collect([$business->address, $business->neighborhood])->filter()->implode(' · ') }}</span></p>
                                    @endif
                                    @if ($business->phone)
                                        <p class="flex items-center gap-2"><x-icon name="phone" class="h-4 w-4 shrink-0 text-slate-400" />{{ $business->phone }}</p>
                                    @endif
                                </div>

                                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                                    @if ($business->is_claimed)
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-brand-700">✓ Perfil verificado</span>
                                    @else
                                        <span class="text-xs font-medium text-slate-400">Não reivindicado</span>
                                    @endif
                                    <span class="inline-flex items-center gap-1 text-sm font-semibold text-brand-700">Ver perfil <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-0.5" /></span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $businesses->links() }}
                </div>
            @endif
        </div>
    </section>
</x-public-layout>
