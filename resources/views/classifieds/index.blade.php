<x-public-layout>
    <x-slot:title>Classificados</x-slot:title>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-3xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Classificados</p>
                    <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Compre e venda em Jarinu</h1>
                    <p class="mt-4 text-base leading-7 text-slate-600">Anúncios de moradores da cidade. O contato é direto com quem anunciou, por WhatsApp ou telefone.</p>
                </div>
                <a href="{{ route('dashboard.classifieds.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
                    Anunciar grátis
                </a>
            </div>

            <form method="GET" action="{{ route('classifieds.index') }}" class="mt-8 grid gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:grid-cols-[1fr_220px_auto] sm:items-end">
                <div>
                    <label for="q" class="block text-sm font-medium text-slate-700">Busca</label>
                    <input id="q" name="q" type="search" value="{{ $search }}" placeholder="O que você procura?" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500" />
                </div>
                <div>
                    <label for="categoria" class="block text-sm font-medium text-slate-700">Categoria</label>
                    <select id="categoria" name="categoria" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                        <option value="">Todas as categorias</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-brand-800 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">Buscar</button>
                    @if ($search !== '' || $categorySlug !== '')
                        <a href="{{ route('classifieds.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Limpar</a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <section class="py-12 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($classifieds->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <h2 class="text-lg font-semibold text-slate-900">Nenhum anúncio encontrado</h2>
                    <p class="mt-2 text-sm text-slate-600">Tente ajustar a busca ou escolher outra categoria.</p>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($classifieds as $classified)
                        <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-slate-300 hover:shadow-md">
                            <a href="{{ route('classifieds.show', $classified) }}" class="block aspect-[4/3] bg-slate-100">
                                @if ($classified->coverImage)
                                    <img src="{{ $classified->coverImage->url() }}" alt="" loading="lazy" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-slate-400">
                                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z" /></svg>
                                    </div>
                                @endif
                            </a>
                            <div class="flex flex-1 flex-col p-5">
                                @if ($classified->category)
                                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-700">{{ $classified->category->name }}</p>
                                @endif
                                <h2 class="mt-2 line-clamp-2 text-base font-semibold text-slate-900">
                                    <a href="{{ route('classifieds.show', $classified) }}" class="hover:text-brand-800">{{ $classified->title }}</a>
                                </h2>
                                <p class="mt-3 text-lg font-bold text-slate-950">{{ $classified->formattedPrice() }}</p>
                                <p class="mt-auto pt-4 text-xs text-slate-500">
                                    {{ collect([$classified->neighborhood, $classified->city])->filter()->implode(', ') }} · {{ $classified->published_at?->diffForHumans() }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $classifieds->links() }}
                </div>
            @endif
        </div>
    </section>
</x-public-layout>
