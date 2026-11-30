<x-public-layout>
    <x-slot:title>Classificados</x-slot:title>

    <x-public.page-hero eyebrow="Classificados" icon="tag" title="Achados da vizinhança" description="Anúncios de moradores de Jarinu. O contato é direto com quem anunciou, por WhatsApp ou telefone. Anunciar é grátis.">
        <x-slot:actions>
            <form method="GET" action="{{ route('classifieds.index') }}" class="flex max-w-3xl flex-col gap-2 rounded-3xl bg-white p-2 shadow-xl shadow-brand-900/10 ring-1 ring-brand-100 sm:flex-row sm:items-center sm:rounded-full">
                <label for="q" class="sr-only">Busca</label>
                <div class="flex flex-1 items-center">
                    <x-icon name="search" class="ml-3 h-5 w-5 shrink-0 text-brand-600" />
                    <input id="q" name="q" type="search" enterkeyhint="search" value="{{ $search }}" placeholder="O que você procura?" class="min-w-0 flex-1 border-0 bg-transparent py-3 text-base focus:ring-0" />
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
                <a href="{{ route('classifieds.index') }}" class="mt-3 inline-flex text-sm font-semibold text-brand-700 hover:text-brand-800">Limpar filtros</a>
            @endif
            <div class="mt-6">
                <a href="{{ route('dashboard.classifieds.create') }}" class="press inline-flex items-center rounded-full bg-clay-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-clay-600">Anunciar grátis</a>
            </div>
        </x-slot:actions>
    </x-public.page-hero>

    <section class="py-12 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($classifieds->isEmpty())
                <div class="rounded-3xl border-2 border-dashed border-sun-200 bg-white/70 p-10 text-center">
                    <h2 class="text-lg font-semibold text-slate-900">Nenhum anúncio encontrado</h2>
                    <p class="mt-2 text-sm text-slate-600">Tente ajustar a busca ou escolher outra categoria.</p>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($classifieds as $classified)
                        @include('classifieds._card', ['classified' => $classified])
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $classifieds->links() }}
                </div>
            @endif
        </div>
    </section>
</x-public-layout>
