<x-admin-layout>
    <x-slot name="title">Nova Categoria · Portal de Jarinu</x-slot>

    <div class="space-y-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">{{ \App\Models\Category::TYPES[$type] }}</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Nova categoria</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                {{ ['guide' => 'Cadastre uma categoria para organizar os comércios e serviços do guia.', 'classified' => 'Cadastre uma categoria para os anúncios de classificados.', 'event' => 'Cadastre um tipo de evento para a agenda.'][$type] }}
            </p>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                <input type="hidden" name="type" value="{{ $type }}">
                @include('admin.categories._form', ['submitLabel' => 'Criar categoria'])
            </form>
        </section>
    </div>
</x-admin-layout>
