<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar postagem: {{ $post->title }}
            </h2>
            <a href="{{ route('dashboard.businesses.posts.index', $business) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Voltar</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('dashboard.businesses.posts.update', [$business, $post]) }}" class="p-6 space-y-6">
                    @method('PUT')
                    @include('dashboard.posts._form', ['submitLabel' => 'Salvar alterações'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
