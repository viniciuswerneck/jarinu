<x-admin-layout>
    <x-slot name="title">Páginas · Tem em Jarinu</x-slot>

    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Conteúdo</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Páginas</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Páginas das seções História, Turismo e institucionais (sobre, termos, privacidade). As institucionais publicadas aparecem no rodapé do site.</p>
            </div>
            <a href="{{ route('admin.pages.create', ['secao' => $section]) }}" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800">Nova página</a>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif

        <nav class="flex gap-2" aria-label="Seção">
            @foreach (\App\Models\Page::SECTIONS as $key => $label)
                <a href="{{ route('admin.pages.index', ['secao' => $key]) }}" @if ($key === $section) aria-current="page" @endif class="{{ $key === $section ? 'bg-brand-700 text-white' : 'bg-white text-slate-700 ring-1 ring-inset ring-slate-200 hover:bg-slate-50' }} rounded-full px-4 py-2 text-sm font-semibold transition">{{ $label }}</a>
            @endforeach
        </nav>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Ordem</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Título</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Atualizada</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($pages as $page)
                            <tr>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">{{ $page->position }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <p class="font-medium text-slate-900">{{ $page->title }}</p>
                                    <p class="text-xs text-slate-500">{{ parse_url($page->url(), PHP_URL_PATH) }}</p>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm">
                                    @if ($page->is_published)
                                        <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-200">Publicada</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">Rascunho</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">{{ $page->updated_at->format('d/m/Y') }}{{ $page->editor ? ' · '.$page->editor->name : '' }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ $page->url() }}" class="font-semibold text-slate-600 hover:text-slate-900">Ver</a>
                                        <a href="{{ route('admin.pages.edit', $page) }}" class="font-semibold text-brand-700 hover:text-brand-800">Editar</a>
                                        <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" onsubmit="return confirm('Remover esta página?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-semibold text-red-600 hover:text-red-700">Remover</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">Nenhuma página nesta seção.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-admin-layout>
