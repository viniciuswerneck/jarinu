<x-public-layout>
    <x-slot:title>História de Jarinu</x-slot:title>

    <section class="bg-brand-950 text-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-200">História</p>
            <h1 class="mt-3 max-w-3xl text-3xl font-bold tracking-tight sm:text-5xl">Conheça a história de Jarinu</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-brand-100">A origem da cidade, seus marcos, pessoas e lugares que fazem parte da memória da comunidade.</p>
        </div>
    </section>

    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($pages->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <h2 class="text-lg font-semibold text-slate-900">Conteúdo em preparação</h2>
                    <p class="mt-2 text-sm text-slate-600">As páginas sobre a história da cidade serão publicadas em breve.</p>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($pages as $page)
                        <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-slate-300 hover:shadow-md">
                            <a href="{{ $page->url() }}" class="block aspect-[16/9] bg-brand-100">
                                @if ($page->coverImageUrl())
                                    <img src="{{ $page->coverImageUrl() }}" alt="" loading="lazy" class="h-full w-full object-cover">
                                @endif
                            </a>
                            <div class="flex flex-1 flex-col p-6">
                                <h2 class="text-lg font-semibold text-slate-900">
                                    <a href="{{ $page->url() }}" class="hover:text-brand-800">{{ $page->title }}</a>
                                </h2>
                                @if ($page->summary)
                                    <p class="mt-2 flex-1 text-sm leading-6 text-slate-600">{{ $page->summary }}</p>
                                @endif
                                <a href="{{ $page->url() }}" class="mt-4 inline-flex items-center text-sm font-semibold text-brand-700 hover:text-brand-800">Ler mais</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-public-layout>
