@php
    $input = 'mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm';
    $label = 'block text-sm font-medium text-slate-700';
@endphp

@csrf

<div class="space-y-6">
    <div class="grid gap-6 sm:grid-cols-3">
        <div>
            <label for="section" class="{{ $label }}">Seção</label>
            <select id="section" name="section" class="{{ $input }}">
                @foreach (\App\Models\Page::SECTIONS as $key => $text)
                    <option value="{{ $key }}" @selected(old('section', $page->section) === $key)>{{ $text }}</option>
                @endforeach
            </select>
            @error('section')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="slug" class="{{ $label }}">Endereço (slug)</label>
            <input id="slug" name="slug" type="text" value="{{ old('slug', $page->slug) }}" placeholder="gerado a partir do título" class="{{ $input }}">
            @error('slug')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="position" class="{{ $label }}">Ordem</label>
            <input id="position" name="position" type="number" min="0" value="{{ old('position', $page->position ?? 0) }}" class="{{ $input }}">
            @error('position')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="title" class="{{ $label }}">Título</label>
        <input id="title" name="title" type="text" value="{{ old('title', $page->title) }}" required maxlength="160" class="{{ $input }}">
        @error('title')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="summary" class="{{ $label }}">Resumo (aparece na listagem e abaixo do título)</label>
        <textarea id="summary" name="summary" rows="2" maxlength="500" class="{{ $input }}">{{ old('summary', $page->summary) }}</textarea>
        @error('summary')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="body" class="{{ $label }}">Conteúdo</label>
        <textarea id="body" name="body" rows="18" required class="{{ $input }} font-mono">{{ old('body', $page->body) }}</textarea>
        <p class="mt-2 text-xs leading-5 text-slate-500">
            Use Markdown: <code>## Título de seção</code>, <code>**negrito**</code>, <code>*itálico*</code>, <code>- item de lista</code>, <code>[texto](https://link)</code>, <code>&gt; citação</code> e <code>![descrição](https://endereço-da-imagem)</code>. HTML é ignorado por segurança.
        </p>
        @error('body')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="cover" class="{{ $label }}">Imagem de capa (JPG, PNG ou WEBP · até 4 MB)</label>
        @if ($page->coverImageUrl())
            <div class="mt-2 flex items-center gap-4">
                <img src="{{ $page->coverImageUrl() }}" alt="" class="h-20 w-36 rounded-md object-cover ring-1 ring-slate-200">
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remove_cover" value="1" class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                    Remover imagem
                </label>
            </div>
        @endif
        <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-800 hover:file:bg-brand-100">
        @error('cover')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <label class="flex items-start gap-3">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published)) class="mt-1 h-4 w-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500">
        <span><span class="text-sm font-medium text-slate-700">Publicada</span><span class="block text-xs text-slate-500">Desmarque para salvar como rascunho (só administradores veem).</span></span>
    </label>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800">{{ $submitLabel }}</button>
    <a href="{{ route('admin.pages.index', ['secao' => $page->section]) }}" class="inline-flex items-center justify-center rounded-md px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Cancelar</a>
    @if ($page->exists)
        <a href="{{ $page->url() }}" target="_blank" class="ml-auto text-sm font-semibold text-slate-600 hover:text-slate-900">Ver página</a>
    @endif
</div>
