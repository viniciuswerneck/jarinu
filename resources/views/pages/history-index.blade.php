<x-public-layout>
    <x-slot:title>História de Jarinu</x-slot:title>

    <x-public.page-hero eyebrow="Nossa história" icon="book" title="Conheça a história de Jarinu" description="A origem da cidade, seus marcos, pessoas e lugares que fazem parte da memória da comunidade." />

    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($pages->isEmpty())
                <div class="rounded-3xl border-2 border-dashed border-clay-200 bg-white/70 p-10 text-center">
                    <h2 class="font-display text-xl font-semibold text-brand-950">Conteúdo em preparação</h2>
                    <p class="mt-2 text-sm text-slate-600">As páginas sobre a história da cidade serão publicadas em breve.</p>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($pages as $page)
                        <article class="group flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-black/5 transition-[transform,box-shadow] duration-200 ease-out-strong hover:-translate-y-1 hover:shadow-xl active:scale-[0.98]">
                            <a href="{{ $page->url() }}" class="block aspect-[16/9] overflow-hidden bg-clay-100">
                                @if ($page->coverImageUrl())
                                    <img src="{{ $page->coverImageUrl() }}" alt="" loading="lazy" class="h-full w-full object-cover transition-transform duration-300 ease-out-strong group-hover:scale-[1.03]">
                                @endif
                            </a>
                            <div class="flex flex-1 flex-col p-6">
                                <h2 class="font-display text-xl font-semibold text-brand-950">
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
