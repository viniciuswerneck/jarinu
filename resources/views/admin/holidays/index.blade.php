<x-admin-layout>
    <x-slot name="title">Feriados · Tem em Jarinu</x-slot>

    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Funcionamento</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Feriados</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                    Cadastre feriados usados para avaliar se empresas estão abertas em datas especiais.
                </p>
            </div>
            <a href="{{ route('admin.holidays.create') }}" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">
                Novo feriado
            </a>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-base font-semibold text-slate-900">Feriados cadastrados</h2>
                <p class="mt-1 text-sm text-slate-600">Feriados recorrentes se aplicam todos os anos na mesma data.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Data</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nome</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Recorrente</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($holidays as $holiday)
                            <tr>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $holiday->date?->format('d/m/Y') }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-900">{{ $holiday->name }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    @if ($holiday->is_recurring)
                                        <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700 ring-1 ring-inset ring-brand-200">Sim</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">Não</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                    <div class="flex items-center justify-end gap-3">
                                        <x-admin.action-button type="edit" :href="route('admin.holidays.edit', $holiday)" :label="'Editar '.$holiday->name" />
                                        <x-admin.action-button type="delete" :action="route('admin.holidays.destroy', $holiday)" :label="'Apagar '.$holiday->name" confirm="Remover este feriado?" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-500">
                                    Nenhum feriado cadastrado ainda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($holidays->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $holidays->links() }}
                </div>
            @endif
        </section>
    </div>
</x-admin-layout>
