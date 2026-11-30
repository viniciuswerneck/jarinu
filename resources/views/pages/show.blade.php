<x-public-layout>
    <x-slot:title>{{ $page->title }}</x-slot:title>
    <x-slot:description>{{ $page->summary }}</x-slot:description>

    @php
        $eyebrow = match ($page->section) {
            \App\Models\Page::SECTION_HISTORY => 'Nossa história',
            \App\Models\Page::SECTION_TOURISM => 'Turismo',
            default => 'Tem em Jarinu',
        };
        $icon = match ($page->section) {
            \App\Models\Page::SECTION_HISTORY => 'book',
            \App\Models\Page::SECTION_TOURISM => 'map-pin',
            default => 'leaf',
        };
    @endphp

    <x-public.page-hero :eyebrow="$eyebrow" :icon="$icon" :title="$page->title" :description="$page->summary" />

    <article class="pb-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @unless ($page->is_published)
                <div class="mb-6 rounded-2xl bg-sun-100 px-5 py-4 text-sm text-sun-900 ring-1 ring-sun-200"><strong>Rascunho.</strong> Só administradores veem esta página.</div>
            @endunless

            <div class="grid grid-cols-1 gap-10 lg:grid-cols-[minmax(0,1fr)_260px]">
                <div class="min-w-0 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-black/5">
                    @if ($page->coverImageUrl())
                        <img src="{{ $page->coverImageUrl() }}" alt="" class="aspect-[16/9] w-full object-cover">
                    @endif
                    <div class="content p-6 sm:p-10">
                        {{ $page->renderedBody() }}
                    </div>
                    <p class="border-t border-slate-100 px-6 py-4 text-xs text-slate-500 sm:px-10">Atualizado em {{ $page->updated_at->format('d/m/Y') }}</p>
                </div>

                @if ($siblings->count() > 1)
                    <aside class="lg:sticky lg:top-36 lg:self-start">
                        <h2 class="text-xs font-semibold uppercase tracking-[0.2em] text-clay-600">{{ match ($page->section) { \App\Models\Page::SECTION_HISTORY => 'Mais sobre Jarinu', \App\Models\Page::SECTION_TOURISM => 'Mais em Turismo', default => 'Páginas' } }}</h2>
                        <ul class="mt-4 space-y-1">
                            @foreach ($siblings as $sibling)
                                <li>
                                    <a href="{{ $sibling->url() }}" @if ($sibling->id === $page->id) aria-current="page" @endif class="{{ $sibling->id === $page->id ? 'bg-brand-100/70 font-semibold text-brand-800' : 'text-slate-600 hover:bg-white hover:text-slate-900' }} block rounded-xl px-4 py-2.5 text-sm transition-colors">{{ $sibling->title }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </aside>
                @endif
            </div>
        </div>
    </article>
</x-public-layout>
