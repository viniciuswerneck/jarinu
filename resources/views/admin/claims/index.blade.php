<x-admin-layout>
    <x-slot name="title">Reivindicações · Tem em Jarinu</x-slot>

    <div class="space-y-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Guia</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Reivindicações</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                Analise solicitações de responsabilidade por empresas e cadastros novos enviados pelos usuários.
            </p>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-base font-semibold text-slate-900">Solicitações</h2>
                <p class="mt-1 text-sm text-slate-600">Aprove ou recuse após conferir a comprovação informada.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Empresa</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Solicitante</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Comprovação</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($claims as $claim)
                            <tr id="claim-{{ $claim->id }}" class="scroll-mt-24 align-top">
                                <td class="px-6 py-4 text-sm">
                                    <div class="font-medium text-slate-900">{{ $claim->business->name }}</div>
                                    <div class="mt-1 text-slate-500">{{ $claim->business->category?->name ?? 'Sem categoria' }}</div>
                                    @if ($claim->is_new_business)
                                        <span class="mt-2 inline-flex items-center rounded-full bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-200">Cadastro novo</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    <div class="font-medium text-slate-900">{{ $claim->responsible_name }}</div>
                                    <div>{{ $claim->responsible_email }}</div>
                                    <div>{{ $claim->responsible_phone }}</div>
                                    <div class="mt-1 text-xs text-slate-500">Conta: {{ $claim->user->name }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    <div class="whitespace-pre-line">{{ $claim->proof }}</div>
                                    @if ($claim->message)
                                        <div class="mt-2 text-xs text-slate-500">Mensagem: {{ $claim->message }}</div>
                                    @endif
                                    @if ($claim->review_notes)
                                        <div class="mt-2 text-xs text-slate-500">Nota: {{ $claim->review_notes }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if ($claim->status === \App\Enums\BusinessClaimStatus::PENDING)
                                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Pendente</span>
                                    @elseif ($claim->status === \App\Enums\BusinessClaimStatus::APPROVED)
                                        <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-200">Aprovada</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-200">Recusada</span>
                                    @endif
                                    @if ($claim->reviewed_at)
                                        <div class="mt-1 text-xs text-slate-500">{{ $claim->reviewed_at->format('d/m/Y H:i') }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right text-sm">
                                    @if ($claim->status === \App\Enums\BusinessClaimStatus::PENDING)
                                        <div class="flex flex-col items-end gap-2">
                                            <form method="POST" action="{{ route('admin.claims.approve', $claim) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="font-semibold text-green-700 hover:text-green-800">Aprovar</button>
                                            </form>
                                            <details class="text-left">
                                                <summary class="cursor-pointer font-semibold text-red-600 hover:text-red-700">Recusar</summary>
                                                <form method="POST" action="{{ route('admin.claims.reject', $claim) }}" class="mt-2 space-y-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <label for="review_notes_{{ $claim->id }}" class="sr-only">Nota da recusa</label>
                                                    <textarea id="review_notes_{{ $claim->id }}" name="review_notes" rows="2" class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" placeholder="Motivo da recusa (opcional)"></textarea>
                                                    <button type="submit" class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">Confirmar recusa</button>
                                                </form>
                                            </details>
                                        </div>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">Nenhuma solicitação de reivindicação no momento.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($claims->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $claims->links() }}
                </div>
            @endif
        </section>
    </div>
</x-admin-layout>
