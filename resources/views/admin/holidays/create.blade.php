<x-admin-layout>
    <x-slot name="title">Novo Feriado · Tem em Jarinu</x-slot>

    <div class="space-y-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Feriados</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Novo feriado</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                Cadastre um feriado para que o horário de funcionamento das empresas possa considerar datas especiais.
            </p>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <form method="POST" action="{{ route('admin.holidays.store') }}">
                @include('admin.holidays._form', ['submitLabel' => 'Criar feriado'])
            </form>
        </section>
    </div>
</x-admin-layout>
