<x-admin-layout>
    <x-slot name="title">Agenda · Portal de Jarinu</x-slot>

    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Conteúdo</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Agenda</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Cadastre festas, eventos e a programação da cidade. Só eventos publicados aparecem no portal.</p>
            </div>
            <a href="{{ route('admin.events.create') }}" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800">Novo evento</a>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif

        <nav class="flex gap-2" aria-label="Período">
            @foreach (['proximos' => 'Próximos e em andamento', 'anteriores' => 'Anteriores'] as $key => $label)
                <a href="{{ route('admin.events.index', $key === 'proximos' ? [] : ['periodo' => $key]) }}" @if ($key === $period) aria-current="page" @endif class="{{ $key === $period ? 'bg-brand-700 text-white' : 'bg-white text-slate-700 ring-1 ring-inset ring-slate-200 hover:bg-slate-50' }} rounded-full px-4 py-2 text-sm font-semibold transition">{{ $label }}</a>
            @endforeach
        </nav>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Data</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Evento</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($events as $event)
                            <tr>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $event->starts_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <p class="font-medium text-slate-900">{{ $event->title }}</p>
                                    <p class="text-xs text-slate-500">{{ collect([$event->category?->name, $event->location_name])->filter()->implode(' · ') }}</p>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    @if ($event->is_published)
                                        <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-200">Publicado</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">Rascunho</span>
                                    @endif
                                    @if ($event->is_featured)
                                        <span class="ml-1 inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 ring-1 ring-inset ring-amber-200">Destaque</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('events.show', $event) }}" class="font-semibold text-slate-600 hover:text-slate-900">Ver</a>
                                        <a href="{{ route('admin.events.edit', $event) }}" class="font-semibold text-brand-700 hover:text-brand-800">Editar</a>
                                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Remover este evento?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-semibold text-red-600 hover:text-red-700">Remover</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-500">Nenhum evento neste período.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($events->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">{{ $events->links() }}</div>
            @endif
        </section>
    </div>
</x-admin-layout>
