<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                    Postagens: {{ $business->name }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">Gerencie as publicações exibidas no perfil público da empresa.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard.businesses.index') }}" class="text-sm font-medium text-brand-700 hover:text-brand-800">Minhas empresas</a>
                <a href="{{ route('dashboard.businesses.posts.create', $business) }}" class="inline-flex items-center rounded-md bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">Nova postagem</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="flash-in rounded-md bg-green-50 p-4 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden border border-slate-200 shadow-sm sm:rounded-2xl">
                <div class="p-6 text-slate-900">
                    @if ($posts->isEmpty())
                        <p class="text-sm text-slate-600">Nenhuma postagem cadastrada ainda.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200">
                                <thead>
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Título</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tipo</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Publicada em</th>
                                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    @foreach ($posts as $post)
                                        <tr>
                                            <td class="px-4 py-4 text-sm font-medium text-slate-900">{{ $post->title }}</td>
                                            <td class="px-4 py-4 text-sm text-slate-600">{{ $post->type->label() }}</td>
                                            <td class="px-4 py-4 text-sm text-slate-600">
                                                @if ($post->status === \App\Enums\BusinessPostStatus::PUBLISHED)
                                                    <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-200">Publicado</span>
                                                @elseif ($post->status === \App\Enums\BusinessPostStatus::DRAFT)
                                                    <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">Rascunho</span>
                                                @else
                                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700 ring-1 ring-inset ring-slate-200">Arquivado</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-4 text-sm text-slate-600">{{ $post->published_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                            <td class="px-4 py-4 text-right text-sm">
                                                <div class="flex items-center justify-end gap-3">
                                                    <a href="{{ route('dashboard.businesses.posts.edit', [$business, $post]) }}" class="font-semibold text-brand-700 hover:text-brand-800">Editar</a>
                                                    <form method="POST" action="{{ route('dashboard.businesses.posts.destroy', [$business, $post]) }}" onsubmit="return confirm('Remover esta postagem?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="font-semibold text-red-600 hover:text-red-800">Remover</button>
                                                    </form>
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
