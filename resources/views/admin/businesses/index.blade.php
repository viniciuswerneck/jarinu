<x-admin-layout>
    <x-slot name="title">Empresas do Guia · Tem em Jarinu</x-slot>

    @php
        $statusLabels = ['published' => 'Publicada', 'draft' => 'Rascunho', 'rejected' => 'Recusada'];
        $statusStyles = [
            'published' => 'bg-green-50 text-green-700 ring-green-200',
            'draft' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'rejected' => 'bg-slate-100 text-slate-600 ring-slate-200',
        ];
        $inputClass = 'mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm';
    @endphp

    <div class="space-y-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Guia</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Empresas</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                Edite, publique ou despublique qualquer perfil do guia e acompanhe quem são os responsáveis.
            </p>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <form method="GET" action="{{ route('admin.businesses.index') }}" class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:grid-cols-2 lg:grid-cols-5">
            <div class="lg:col-span-2">
                <label for="q" class="block text-sm font-medium text-slate-700">Buscar</label>
                <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Nome ou bairro" class="{{ $inputClass }}">
            </div>
            <div>
                <label for="categoria" class="block text-sm font-medium text-slate-700">Categoria</label>
                <select id="categoria" name="categoria" class="{{ $inputClass }}">
                    <option value="">Todas</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(($filters['categoria'] ?? null) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
                <select id="status" name="status" class="{{ $inputClass }}">
                    <option value="">Todos</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? null) === $status->value)>{{ $statusLabels[$status->value] }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="reivindicada" class="block text-sm font-medium text-slate-700">Reivindicação</label>
                <select id="reivindicada" name="reivindicada" class="{{ $inputClass }}">
                    <option value="">Todas</option>
                    <option value="sim" @selected(($filters['reivindicada'] ?? null) === 'sim')>Reivindicadas</option>
                    <option value="nao" @selected(($filters['reivindicada'] ?? null) === 'nao')>Não reivindicadas</option>
                </select>
            </div>
            <div class="flex items-center gap-3 sm:col-span-2 lg:col-span-5">
                <button type="submit" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800">Filtrar</button>
                <a href="{{ route('admin.businesses.index') }}" class="inline-flex items-center justify-center rounded-md px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Limpar</a>
            </div>
        </form>

        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif
        @if ($errors->has('ids') || $errors->has('action'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first('ids') ?: $errors->first('action') }}</div>
        @endif

        <form id="bulk-form" method="POST" action="{{ route('admin.businesses.bulk') }}">@csrf</form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" x-data="{ selected: [], all: {{ $businesses->pluck('id')->toJson() }} }">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-base font-semibold text-slate-900">{{ $businesses->total() }} {{ $businesses->total() === 1 ? 'empresa' : 'empresas' }}</h2>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm text-slate-500" x-text="selected.length ? selected.length + ' selecionada(s)' : 'Selecione para agir em lote'"></span>
                    <button type="submit" form="bulk-form" name="action" value="publish" :disabled="! selected.length" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-40">Publicar selecionadas</button>
                    <button type="submit" form="bulk-form" name="action" value="delete" :disabled="! selected.length" onclick="return confirm('Apagar as empresas selecionadas? As reivindicadas são mantidas. Não dá para desfazer.')" class="rounded-md bg-white px-3 py-1.5 text-xs font-semibold text-red-600 ring-1 ring-inset ring-red-200 hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-40">Apagar selecionadas</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="w-10 py-3 pl-6">
                                <label class="sr-only" for="select-all">Selecionar todas desta página</label>
                                <input id="select-all" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500" :checked="all.length && selected.length === all.length" @change="selected = $event.target.checked ? [...all] : []">
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nome</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Categoria</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Reivindicação</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Origem</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($businesses as $business)
                            <tr>
                                <td class="w-10 py-4 pl-6">
                                    <label class="sr-only" for="select-{{ $business->id }}">Selecionar {{ $business->name }}</label>
                                    <input id="select-{{ $business->id }}" type="checkbox" name="ids[]" value="{{ $business->id }}" form="bulk-form" x-model.number="selected" class="h-4 w-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500">
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <p class="font-medium text-slate-900">{{ $business->name }}</p>
                                    @if ($business->neighborhood)
                                        <p class="text-xs text-slate-500">{{ $business->neighborhood }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $business->category?->name ?? '—' }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusStyles[$business->status->value] }}">{{ $statusLabels[$business->status->value] }}</span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                    @if ($business->is_claimed)
                                        Reivindicada · {{ $business->responsibles_count }} {{ $business->responsibles_count === 1 ? 'responsável' : 'responsáveis' }}
                                    @else
                                        Não reivindicada
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ match (true) { $business->source === 'overture' => 'Overture Maps', $business->source === 'prefeitura' => 'Prefeitura', (bool) $business->osm_id => 'OpenStreetMap', default => 'Cadastro' } }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('guide.show', $business) }}" target="_blank" class="font-semibold text-slate-600 hover:text-slate-900">Ver</a>
                                        @if ($business->status !== \App\Enums\BusinessStatus::PUBLISHED)
                                            <form method="POST" action="{{ route('admin.businesses.publish', $business) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="font-semibold text-green-700 hover:text-green-800">Publicar</button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.businesses.edit', $business) }}" class="font-semibold text-brand-700 hover:text-brand-800">Editar</a>
                                        @unless ($business->is_claimed)
                                            <form method="POST" action="{{ route('admin.businesses.destroy', $business) }}" onsubmit="return confirm('Apagar esta empresa? Não dá para desfazer.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-semibold text-red-600 hover:text-red-700">Apagar</button>
                                            </form>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500">
                                    Nenhuma empresa encontrada.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($businesses->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $businesses->links() }}
                </div>
            @endif
        </section>
    </div>
</x-admin-layout>
