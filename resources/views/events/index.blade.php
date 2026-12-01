<x-public-layout>
    <x-slot:title>Agenda</x-slot:title>

    <x-public.page-hero eyebrow="Agenda" icon="calendar" title="O que acontece em Jarinu" description="Festas, feiras, cultura, esporte e encontros da comunidade. Programação conferida pela equipe do Tem em Jarinu.">
        <x-slot:actions>
            <div class="flex flex-col gap-4">
                <nav class="flex flex-wrap gap-2" aria-label="Período">
                    @foreach (['proximos' => 'Próximos eventos', 'anteriores' => 'Eventos anteriores'] as $key => $label)
                        @php($active = ($key === 'anteriores') === $past)
                        <a href="{{ route('events.index', array_filter(['periodo' => $key === 'anteriores' ? 'anteriores' : null, 'categoria' => $categorySlug ?: null])) }}" @if ($active) aria-current="page" @endif class="{{ $active ? 'bg-brand-700 text-white shadow-sm' : 'bg-white/90 text-slate-700 ring-1 ring-black/5 hover:bg-white' }} rounded-full px-5 py-2.5 text-sm font-semibold transition">{{ $label }}</a>
                    @endforeach
                </nav>
                <nav class="flex flex-wrap gap-2" aria-label="Categorias">
                    <a href="{{ route('events.index', array_filter(['periodo' => $past ? 'anteriores' : null])) }}" class="{{ $categorySlug === '' ? 'bg-brand-950 text-white' : 'bg-white/90 text-slate-700 ring-1 ring-black/5 hover:bg-white' }} rounded-full px-4 py-2 text-xs font-semibold transition">Todas</a>
                    @foreach ($categories as $category)
                        @php($style = $category->style())
                        <a href="{{ route('events.index', array_filter(['periodo' => $past ? 'anteriores' : null, 'categoria' => $category->slug])) }}" class="{{ $categorySlug === $category->slug ? $style['bg'].' text-white' : 'bg-white/90 text-slate-700 ring-1 ring-black/5 hover:bg-white' }} inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold transition"><x-fa :name="$style['icon']" class="h-3.5 w-3.5" />{{ $category->name }}</a>
                    @endforeach
                </nav>
            </div>
        </x-slot:actions>
    </x-public.page-hero>

    <section class="py-12 sm:py-14">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            @forelse ($months as $month => $monthEvents)
                <div class="mb-10">
                    <h2 class="mb-4 text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $month)->locale('pt_BR')->translatedFormat('F \\d\\e Y') }}</h2>
                    <div class="space-y-4">
                        @foreach ($monthEvents as $event)
                            @include('events._card', ['event' => $event])
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <h2 class="text-lg font-semibold text-slate-900">{{ $past ? 'Nenhum evento anterior' : 'Nenhum evento programado' }}</h2>
                    <p class="mt-2 text-sm text-slate-600">Volte em breve: a agenda é atualizada com frequência.</p>
                </div>
            @endforelse

            {{ $events->links() }}

            <aside class="mt-12 flex flex-col gap-5 rounded-3xl bg-brand-950 p-6 text-white sm:flex-row sm:items-center sm:justify-between sm:p-8" aria-labelledby="divulgar-evento">
                <div class="max-w-2xl">
                    <h2 id="divulgar-evento" class="text-lg font-bold">Quer divulgar um evento nesta agenda?</h2>
                    <p class="mt-2 text-sm leading-6 text-white/80">
                        Mande pra gente o link da postagem do evento (Instagram, Facebook, site ou ingresso), com data, horário e local.
                        A equipe confere as informações e publica na agenda, sem custo.
                    </p>
                </div>
                <a href="{{ route('contact.create', ['assunto' => 'evento']) }}" class="press inline-flex shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-full bg-sun-400 px-5 py-2.5 text-sm font-bold text-brand-950 transition hover:bg-sun-300">
                    <x-icon name="calendar" class="h-4 w-4" />
                    Enviar meu evento
                </a>
            </aside>
        </div>
    </section>
</x-public-layout>
