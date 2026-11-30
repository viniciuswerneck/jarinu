<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">Novo anúncio</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-200 shadow-sm sm:rounded-2xl">
                <form method="POST" action="{{ route('dashboard.classifieds.store') }}" enctype="multipart/form-data" class="p-6 space-y-6">
                    @include('dashboard.classifieds._form', ['submitLabel' => 'Enviar para análise'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
