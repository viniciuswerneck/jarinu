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

    @php
        $selectedIcon = old('icon', $category->icon ?? '');
        $defaultIcon = \App\Support\CategoryIcon::DEFAULTS[old('slug', $category->slug ?? '')] ?? \App\Support\CategoryIcon::FALLBACK;
    @endphp
    <fieldset
        x-data="{
            q: '',
            plain(text) { return text.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); },
            matches(words) { return this.q.trim() === '' || words.includes(this.plain(this.q.trim())); },
        }"
    >
        <legend class="block text-sm font-medium text-slate-700">Ícone</legend>
        <p class="mt-1 text-xs text-slate-500">Desenho mostrado no guia, nos classificados e na agenda. Sem escolha, usa o ícone padrão da categoria.</p>
        <input
            type="search"
            data-icon-search
            x-model="q"
            placeholder="Buscar ícone: pet, cama, pão, carro…"
            aria-label="Buscar ícone"
            class="mt-3 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:max-w-sm sm:text-sm"
        >
        <div class="mt-3 grid max-h-80 grid-cols-3 gap-2 overflow-y-auto rounded-lg border border-slate-200 p-2 sm:grid-cols-5 lg:grid-cols-6">
            <label class="flex cursor-pointer flex-col items-center gap-1.5 rounded-md p-2 text-center text-[11px] leading-tight text-slate-600 ring-1 ring-inset ring-slate-200 hover:bg-slate-50 has-[:checked]:bg-brand-50 has-[:checked]:text-brand-800 has-[:checked]:ring-2 has-[:checked]:ring-brand-500">
                <input type="radio" name="icon" value="" class="sr-only" @checked($selectedIcon === '' || $selectedIcon === null)>
                <x-fa :name="$defaultIcon" class="h-6 w-6" />
                Padrão
            </label>
            @foreach (\App\Support\CategoryIcon::OPTIONS as $name => $words)
                <label
                    x-show="matches($el.dataset.words)"
                    data-words="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($words.' '.$name)) }}"
                    title="{{ $words }}"
                    class="flex cursor-pointer flex-col items-center gap-1.5 rounded-md p-2 text-center text-[11px] leading-tight text-slate-600 ring-1 ring-inset ring-slate-200 hover:bg-slate-50 has-[:checked]:bg-brand-50 has-[:checked]:text-brand-800 has-[:checked]:ring-2 has-[:checked]:ring-brand-500"
                >
                    <input type="radio" name="icon" value="{{ $name }}" @checked($selectedIcon === $name) class="sr-only">
                    <x-fa :name="$name" class="h-6 w-6" />
                    {{ \Illuminate\Support\Str::before($words, ',') }}
                </label>
            @endforeach
        </div>
        @error('icon')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </fieldset>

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
