<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">Editar anúncio</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-200 shadow-sm sm:rounded-2xl">
                <form method="POST" action="{{ route('dashboard.classifieds.update', $classified) }}" enctype="multipart/form-data" class="p-6 space-y-6">
                    @method('PUT')
                    @include('dashboard.classifieds._form', ['submitLabel' => 'Salvar e reenviar para análise'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
