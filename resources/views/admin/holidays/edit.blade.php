<x-admin-layout>
    <x-slot name="title">Editar Feriado · Tem em Jarinu</x-slot>

    <div class="space-y-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Feriados</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Editar feriado</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                Atualize as informações do feriado.
            </p>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <form method="POST" action="{{ route('admin.holidays.update', $holiday) }}">
                @method('PUT')
                @include('admin.holidays._form', ['submitLabel' => 'Salvar alterações'])
            </form>
        </section>
    </div>
</x-admin-layout>
