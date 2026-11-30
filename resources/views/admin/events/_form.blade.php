@php
    $input = 'mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm';
    $label = 'block text-sm font-medium text-slate-700';
@endphp

@csrf

<div class="space-y-6">
    <div>
        <label for="title" class="{{ $label }}">Título</label>
        <input id="title" name="title" type="text" value="{{ old('title', $event->title) }}" required maxlength="160" class="{{ $input }}">
        @error('title')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid gap-6 sm:grid-cols-3">
        <div>
            <label for="starts_at" class="{{ $label }}">Início</label>
            <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" required class="{{ $input }}">
            @error('starts_at')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="ends_at" class="{{ $label }}">Término (opcional)</label>
            <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}" class="{{ $input }}">
            @error('ends_at')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="category_id" class="{{ $label }}">Categoria</label>
            <select id="category_id" name="category_id" class="{{ $input }}">
                <option value="">Sem categoria</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $event->category_id) == $category->id)>{{ $category->name }}{{ $category->is_active ? '' : ' (inativa)' }}</option>
                @endforeach
            </select>
            @error('category_id')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="description" class="{{ $label }}">Descrição</label>
        <textarea id="description" name="description" rows="6" required class="{{ $input }}">{{ old('description', $event->description) }}</textarea>
        @error('description')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid gap-6 sm:grid-cols-3">
        @foreach ([['location_name', 'Local', true], ['address', 'Endereço', false], ['neighborhood', 'Bairro', false], ['price_info', 'Entrada (ex.: Gratuito, R$ 20)', false], ['organizer', 'Organizador', false], ['contact', 'Contato', false]] as [$field, $text, $required])
            <div>
                <label for="{{ $field }}" class="{{ $label }}">{{ $text }}</label>
                <input id="{{ $field }}" name="{{ $field }}" type="text" value="{{ old($field, $event->{$field}) }}" @required($required) class="{{ $input }}">
                @error($field)<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        @endforeach
    </div>

    <div>
        <label for="link" class="{{ $label }}">Link para mais informações</label>
        <input id="link" name="link" type="url" value="{{ old('link', $event->link) }}" placeholder="https://" class="{{ $input }}">
        @error('link')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="image" class="{{ $label }}">Imagem de capa (JPG, PNG ou WEBP · até 4 MB)</label>
        @if ($event->imageUrl())
            <div class="mt-2 flex items-center gap-4">
                <img src="{{ $event->imageUrl() }}" alt="" class="h-20 w-36 rounded-md object-cover ring-1 ring-slate-200">
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                    Remover imagem
                </label>
            </div>
        @endif
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-800 hover:file:bg-brand-100">
        @error('image')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="flex flex-col gap-4 sm:flex-row sm:gap-8">
        <label class="flex items-start gap-3">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $event->is_published)) class="mt-1 h-4 w-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500">
            <span><span class="text-sm font-medium text-slate-700">Publicado</span><span class="block text-xs text-slate-500">Desmarque para salvar como rascunho.</span></span>
        </label>
        <label class="flex items-start gap-3">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $event->is_featured)) class="mt-1 h-4 w-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500">
            <span><span class="text-sm font-medium text-slate-700">Destaque</span><span class="block text-xs text-slate-500">Aparece com selo e pode ir para a página inicial.</span></span>
        </label>
    </div>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800">{{ $submitLabel }}</button>
    <a href="{{ route('admin.events.index') }}" class="inline-flex items-center justify-center rounded-md px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Cancelar</a>
</div>
