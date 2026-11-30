<x-admin-layout>
    <x-slot name="title">Editar evento · Portal de Jarinu</x-slot>

    <div class="space-y-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Agenda</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Editar evento</h1>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
                @method('PUT')
                @include('admin.events._form', ['submitLabel' => 'Salvar alterações'])
            </form>
        </section>
    </div>
</x-admin-layout>
