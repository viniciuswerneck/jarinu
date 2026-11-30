<x-public-layout>
    <x-slot:title>Guia de comércios e serviços</x-slot:title>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-3xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Guia</p>
                    <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Comércios e serviços de Jarinu</h1>
                    <p class="mt-4 text-base leading-7 text-slate-600">Encontre empresas, profissionais e serviços locais com informações de contato e localização.</p>
                </div>
                <a href="{{ route('businesses.register.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-lg border border-brand-200 bg-brand-50 px-4 py-2.5 text-sm font-semibold text-brand-800 transition hover:bg-brand-100">
                    Cadastrar minha empresa
                </a>
            </div>

            <form method="GET" action="{{ route('guide.index') }}" class="mt-8 grid gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:grid-cols-[1fr_220px_auto] sm:items-end">
                <div>
                    <label for="q" class="block text-sm font-medium text-slate-700">Busca</label>
                    <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Nome, descrição ou bairro" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500" />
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
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-brand-800 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">Buscar</button>
                    @if ($search !== '' || $categorySlug !== '')
                        <a href="{{ route('guide.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Limpar</a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <section class="py-12 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-8 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif
            @if ($businesses->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <h2 class="text-lg font-semibold text-slate-900">Nenhuma empresa encontrada</h2>
                    <p class="mt-2 text-sm text-slate-600">Tente ajustar a busca ou escolher outra categoria.</p>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($businesses as $business)
                        <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-slate-300 hover:shadow-md">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    @if ($business->category)
                                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-700">{{ $business->category->name }}</p>
                                    @endif
                                    <h2 class="mt-2 text-lg font-semibold text-slate-900">
                                        <a href="{{ route('guide.show', $business) }}" class="hover:text-brand-800">{{ $business->name }}</a>
                                    </h2>
                                </div>
                                @unless ($business->is_claimed)
                                    <span class="inline-flex shrink-0 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-800 ring-1 ring-inset ring-amber-200">Não reivindicado</span>
                                @endunless
                            </div>

                            @if ($business->description)
                                <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-600">{{ $business->description }}</p>
                            @endif

                            <dl class="mt-4 space-y-2 text-sm text-slate-600">
                                @if ($business->neighborhood || $business->address)
                                    <div class="flex gap-2">
                                        <dt class="sr-only">Endereço</dt>
                                        <dd>{{ collect([$business->address, $business->neighborhood])->filter()->implode(' · ') }}</dd>
                                    </div>
                                @endif
                                @if ($business->phone)
                                    <div class="flex gap-2">
                                        <dt class="font-medium text-slate-500">Telefone:</dt>
                                        <dd>{{ $business->phone }}</dd>
                                    </div>
                                @endif
                            </dl>

                            <div class="mt-6 pt-4 border-t border-slate-100">
                                <a href="{{ route('guide.show', $business) }}" class="inline-flex items-center text-sm font-semibold text-brand-700 hover:text-brand-800">
                                    Ver perfil
                                    <svg class="ml-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                                </a>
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
