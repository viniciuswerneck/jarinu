<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Minhas empresas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($businesses->isEmpty())
                        <p class="text-sm text-gray-600">Você ainda não possui empresas vinculadas ao seu perfil.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Empresa</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Categoria</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Status</th>
                                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @foreach ($businesses as $business)
                                        <tr>
                                            <td class="px-4 py-4 text-sm font-medium text-gray-900">{{ $business->name }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-600">{{ $business->category?->name ?? 'Sem categoria' }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-600">
                                                @if ($business->status === \App\Enums\BusinessStatus::PUBLISHED)
                                                    <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-200">Publicada</span>
                                                @else
                                                    <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Rascunho</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-4 text-right text-sm">
                                                <div class="flex items-center justify-end gap-3">
                                                    <a href="{{ route('dashboard.businesses.posts.index', $business) }}" class="font-semibold text-indigo-600 hover:text-indigo-800">Postagens</a>
                                                    <a href="{{ route('dashboard.businesses.edit', $business) }}" class="font-semibold text-indigo-600 hover:text-indigo-800">Editar perfil</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
