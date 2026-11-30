<x-admin-layout>
    <x-slot name="title">Editar usuário · Tem em Jarinu</x-slot>

    <div class="space-y-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Usuários</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Editar usuário</h1>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @method('PUT')
                @include('admin.users._form', ['submitLabel' => 'Salvar alterações'])
            </form>
        </section>
    </div>
</x-admin-layout>
