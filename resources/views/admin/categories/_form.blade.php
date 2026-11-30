@csrf

<div class="space-y-6">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Nome</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $category->name ?? '') }}"
            required
            class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm"
        >
        @error('name')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="slug" class="block text-sm font-medium text-slate-700">Slug</label>
        <input
            id="slug"
            name="slug"
            type="text"
            value="{{ old('slug', $category->slug ?? '') }}"
            required
            class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm"
        >
        <p class="mt-2 text-xs text-slate-500">Identificador usado na URL, por exemplo: farmacias.</p>
        @error('slug')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-start gap-3">
        <input
            id="is_active"
            name="is_active"
            type="checkbox"
            value="1"
            @checked(old('is_active', $category->is_active ?? true))
            class="mt-1 h-4 w-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500"
        >
        <div>
            <label for="is_active" class="text-sm font-medium text-slate-700">Categoria ativa</label>
            <p class="text-xs text-slate-500">Categorias inativas não devem aparecer nas áreas públicas do guia.</p>
        </div>
    </div>
    @error('is_active')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">
        {{ $submitLabel }}
    </button>
    <a href="{{ route('admin.categories.index', $type === 'guide' ? [] : ['tipo' => $type]) }}" class="inline-flex items-center justify-center rounded-md px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">
        Cancelar
    </a>
</div>
