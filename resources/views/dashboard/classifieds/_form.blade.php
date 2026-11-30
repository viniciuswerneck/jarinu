@php
    $input = 'mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500';
    $current = $classified ?? null;
    $price = old('price', $current?->price !== null ? number_format((float) $current->price, 2, ',', '.') : '');
@endphp

@csrf

<div>
    <x-input-label for="title" value="Título do anúncio" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $current?->title)" maxlength="120" required placeholder="Ex.: Bicicleta aro 29 seminova" />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>

<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <x-input-label for="category_id" value="Categoria" />
        <select id="category_id" name="category_id" required class="{{ $input }}">
            <option value="">Selecione</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $current?->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="price" value="Preço (R$)" />
        <x-text-input id="price" name="price" type="text" inputmode="decimal" class="mt-1 block w-full" :value="$price" placeholder="Deixe em branco para &quot;A combinar&quot;" />
        <x-input-error :messages="$errors->get('price')" class="mt-2" />
    </div>
</div>

<div>
    <x-input-label for="description" value="Descrição" />
    <textarea id="description" name="description" rows="6" required class="{{ $input }}" placeholder="Estado de conservação, tempo de uso, motivo da venda...">{{ old('description', $current?->description) }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div class="grid gap-6 sm:grid-cols-3">
    <div>
        <x-input-label for="neighborhood" value="Bairro" />
        <x-text-input id="neighborhood" name="neighborhood" type="text" class="mt-1 block w-full" :value="old('neighborhood', $current?->neighborhood)" />
        <x-input-error :messages="$errors->get('neighborhood')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="whatsapp" value="WhatsApp" />
        <x-text-input id="whatsapp" name="whatsapp" type="tel" inputmode="tel" autocomplete="tel" class="mt-1 block w-full" :value="old('whatsapp', $current?->whatsapp)" placeholder="(11) 90000-0000" />
        <x-input-error :messages="$errors->get('whatsapp')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="phone" value="Telefone" />
        <x-text-input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" class="mt-1 block w-full" :value="old('phone', $current?->phone)" />
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>
</div>
<p class="-mt-3 text-xs text-slate-500">Informe pelo menos um contato. Ele ficará visível no anúncio.</p>

@if ($current && $current->images->isNotEmpty())
    <fieldset>
        <legend class="block text-sm font-medium text-slate-700">Fotos atuais</legend>
        <div class="mt-2 grid grid-cols-3 gap-3 sm:grid-cols-5">
            @foreach ($current->images as $image)
                <label class="block cursor-pointer">
                    <img src="{{ $image->url() }}" alt="" class="aspect-square w-full rounded-md object-cover">
                    <span class="mt-1 flex items-center gap-1.5 text-xs text-slate-600">
                        <input type="checkbox" name="remove_images[]" value="{{ $image->id }}" class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                        Remover
                    </span>
                </label>
            @endforeach
        </div>
    </fieldset>
@endif

<div>
    <x-input-label for="images" value="Adicionar fotos (até {{ \App\Models\Classified::MAX_IMAGES }} no total · JPG, PNG ou WEBP · até 4 MB cada)" />
    <input id="images" name="images[]" type="file" multiple accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-800 hover:file:bg-brand-100">
    <x-input-error :messages="$errors->get('images')" class="mt-2" />
    @foreach ($errors->get('images.*') as $messages)
        <x-input-error :messages="$messages" class="mt-2" />
    @endforeach
</div>

<div class="rounded-md bg-amber-50 px-4 py-3 text-sm text-amber-900">
    Anunciar é <strong class="font-semibold">gratuito</strong>. Todo anúncio passa por análise antes de aparecer nos classificados. {{ $current ? 'Ao salvar alterações, ele volta para análise.' : '' }}
    Publicado, fica no ar por {{ \App\Models\Classified::LIFETIME_DAYS }} dias e pode ser renovado ou pausado quando quiser.
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ $submitLabel }}</x-primary-button>
    <a href="{{ route('dashboard.classifieds.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Cancelar</a>
</div>
