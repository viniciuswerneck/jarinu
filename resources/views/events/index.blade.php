<x-public-layout>
    <x-slot:title>Agenda</x-slot:title>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
            <div class="max-w-3xl">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Agenda</p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">O que acontece em Jarinu</h1>
                <p class="mt-4 text-base leading-7 text-slate-600">Festas, eventos culturais, esportivos e da comunidade. Programação conferida pela equipe do portal.</p>
            </div>

            <div class="mt-8 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <nav class="flex flex-wrap gap-2" aria-label="Período">
                    @foreach (['proximos' => 'Próximos eventos', 'anteriores' => 'Eventos anteriores'] as $key => $label)
                        @php($active = ($key === 'anteriores') === $past)
                        <a href="{{ route('events.index', array_filter(['periodo' => $key === 'anteriores' ? 'anteriores' : null, 'categoria' => $categorySlug ?: null])) }}" @if ($active) aria-current="page" @endif class="{{ $active ? 'bg-brand-800 text-white' : 'bg-white text-slate-700 ring-1 ring-inset ring-slate-200 hover:bg-slate-50' }} rounded-full px-4 py-2 text-sm font-semibold transition">{{ $label }}</a>
                    @endforeach
                </nav>
                <nav class="flex flex-wrap gap-2" aria-label="Categorias">
                    <a href="{{ route('events.index', array_filter(['periodo' => $past ? 'anteriores' : null])) }}" class="{{ $categorySlug === '' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} rounded-full px-3 py-1.5 text-xs font-semibold transition">Todas</a>
                    @foreach ($categories as $category)
                        <a href="{{ route('events.index', array_filter(['periodo' => $past ? 'anteriores' : null, 'categoria' => $category->slug])) }}" class="{{ $categorySlug === $category->slug ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} rounded-full px-3 py-1.5 text-xs font-semibold transition">{{ $category->name }}</a>
                    @endforeach
                </nav>
            </div>
        </div>
    </section>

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
        </div>
    </section>
</x-public-layout>
