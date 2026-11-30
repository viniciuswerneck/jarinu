<x-admin-layout>
    <x-slot name="title">Categorias · Portal de Jarinu</x-slot>

    @php($typeParams = $type === 'guide' ? [] : ['tipo' => $type])

    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">{{ \App\Models\Category::TYPES[$type] }}</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Categorias</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                    {{ ['guide' => 'Organize as categorias usadas no guia de comércios e serviços de Jarinu.', 'classified' => 'Organize as categorias em que as pessoas publicam seus anúncios.', 'event' => 'Organize os tipos de evento exibidos na agenda da cidade.'][$type] }}
                </p>
            </div>
            <a href="{{ route('admin.categories.create', $typeParams) }}" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">
                Nova categoria
            </a>
        </div>

        <nav class="flex gap-2" aria-label="Tipo de categoria">
            @foreach (\App\Models\Category::TYPES as $key => $label)
                <a href="{{ route('admin.categories.index', $key === 'guide' ? [] : ['tipo' => $key]) }}" @if ($key === $type) aria-current="page" @endif class="{{ $key === $type ? 'bg-brand-700 text-white' : 'bg-white text-slate-700 ring-1 ring-inset ring-slate-200 hover:bg-slate-50' }} rounded-full px-4 py-2 text-sm font-semibold transition">{{ $label }}</a>
            @endforeach
        </nav>

        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-base font-semibold text-slate-900">Categorias cadastradas</h2>
                <p class="mt-1 text-sm text-slate-600">Categorias inativas deixam de aparecer nas áreas públicas.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nome</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Slug</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($categories as $category)
                            <tr>
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-900">{{ $category->name }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $category->slug }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    @if ($category->is_active)
                                        <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-200">Ativa</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">Inativa</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="font-semibold text-brand-700 hover:text-brand-800">Editar</a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Remover esta categoria?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-semibold text-red-600 hover:text-red-700">Remover</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-500">
                                    Nenhuma categoria cadastrada ainda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $categories->links() }}
                </div>
            @endif
        </section>
    </div>
</x-admin-layout>
