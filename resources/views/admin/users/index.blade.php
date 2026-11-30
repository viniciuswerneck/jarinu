<x-admin-layout>
    <x-slot name="title">Usuários · Tem em Jarinu</x-slot>

    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Contas</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Usuários</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Contas de moradores, comerciantes e administradores.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">Novo usuário</a>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-2 sm:flex-row">
            <label for="q" class="sr-only">Buscar</label>
            <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Nome ou e-mail" class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:w-64">
            <label for="papel" class="sr-only">Papel</label>
            <select id="papel" name="papel" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                <option value="">Todos os papéis</option>
                <option value="super_admin" @selected(($filters['papel'] ?? '') === 'super_admin')>Administradores</option>
                <option value="user" @selected(($filters['papel'] ?? '') === 'user')>Usuários</option>
            </select>
            <label for="email-filter" class="sr-only">E-mail</label>
            <select id="email-filter" name="email" class="rounded-md border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                <option value="">Qualquer e-mail</option>
                <option value="confirmado" @selected(($filters['email'] ?? '') === 'confirmado')>E-mail confirmado</option>
                <option value="pendente" @selected(($filters['email'] ?? '') === 'pendente')>E-mail pendente</option>
            </select>
            <button type="submit" class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-slate-700 ring-1 ring-inset ring-slate-300 hover:bg-slate-50">Filtrar</button>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pessoa</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Papel</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Atividade</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Desde</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($users as $user)
                            <tr class="align-top">
                                <td class="px-6 py-4 text-sm">
                                    <div class="font-medium text-slate-900">{{ $user->name }} @if ($user->is(auth()->user()))<span class="text-xs font-normal text-slate-400">(você)</span>@endif</div>
                                    <div class="text-slate-500 [overflow-wrap:anywhere]">{{ $user->email }}</div>
                                    @unless ($user->hasVerifiedEmail())
                                        <span class="mt-1 inline-flex rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-200">E-mail pendente</span>
                                    @endunless
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if ($user->isAdmin())
                                        <span class="inline-flex rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700 ring-1 ring-inset ring-brand-200">Administrador</span>
                                    @else
                                        <span class="text-slate-600">Usuário</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $user->classifieds_count }} classificados · {{ $user->businesses_count }} empresas · {{ $user->reviews_count }} avaliações
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">{{ $user->created_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 text-right text-sm">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="font-semibold text-brand-700 hover:text-brand-800">Editar</a>
                                        @unless ($user->is(auth()->user()))
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Apagar esta conta? Os classificados e avaliações dela também serão apagados. Não dá para desfazer.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-semibold text-red-600 hover:text-red-700">Apagar</button>
                                            </form>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">Nenhum usuário encontrado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">{{ $users->links() }}</div>
            @endif
        </section>
    </div>
</x-admin-layout>
