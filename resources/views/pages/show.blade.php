<x-public-layout>
    <x-slot:title>{{ $page->title }}</x-slot:title>

    @php($isHistory = $page->section === \App\Models\Page::SECTION_HISTORY)

    <article class="py-10 sm:py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if ($isHistory)
                <nav class="text-sm text-slate-500" aria-label="Navegação estrutural">
                    <a href="{{ route('history.index') }}" class="font-medium text-brand-700 hover:text-brand-800">História</a>
                </nav>
            @endif

            @unless ($page->is_published)
                <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900"><strong>Rascunho.</strong> Só administradores veem esta página.</div>
            @endunless

            <div class="mt-6 grid gap-10 lg:grid-cols-[1fr_260px]">
                <div class="min-w-0">
                    <header>
                        <h1 class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">{{ $page->title }}</h1>
                        @if ($page->summary)
                            <p class="mt-4 text-lg leading-8 text-slate-600">{{ $page->summary }}</p>
                        @endif
                    </header>

                    @if ($page->coverImageUrl())
                        <img src="{{ $page->coverImageUrl() }}" alt="" class="mt-8 aspect-[16/9] w-full rounded-2xl object-cover">
                    @endif

                    <div class="content mt-8">
                        {{ $page->renderedBody() }}
                    </div>

                    <p class="mt-12 text-xs text-slate-500">Atualizado em {{ $page->updated_at->format('d/m/Y') }}</p>
                </div>

                @if ($siblings->count() > 1)
                    <aside>
                        <h2 class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">{{ $isHistory ? 'Mais sobre Jarinu' : 'Páginas' }}</h2>
                        <ul class="mt-4 space-y-1">
                            @foreach ($siblings as $sibling)
                                <li>
                                    <a href="{{ $sibling->url() }}" @if ($sibling->id === $page->id) aria-current="page" @endif class="{{ $sibling->id === $page->id ? 'bg-brand-50 font-semibold text-brand-800' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }} block rounded-md px-3 py-2 text-sm">{{ $sibling->title }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </aside>
                @endif
            </div>
        </div>
    </article>
</x-public-layout>
