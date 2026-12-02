<x-admin-layout>
    <x-slot name="title">Editar Empresa · Tem em Jarinu</x-slot>

    @php
        $claimLabels = ['pending' => 'Pendente', 'approved' => 'Aprovada', 'rejected' => 'Recusada'];
        $inputClass = 'mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm';
        $textFields = [
            ['name', 'Nome da empresa', 'text'],
            ['address', 'Endereço', 'text'],
            ['neighborhood', 'Bairro', 'text'],
            ['city', 'Cidade', 'text'],
            ['state', 'UF', 'text'],
            ['phone', 'Telefone', 'text'],
            ['whatsapp', 'WhatsApp', 'text'],
            ['email', 'E-mail', 'email'],
            ['website', 'Site', 'url'],
            ['instagram', 'Instagram (URL)', 'text'],
            ['facebook', 'Facebook (URL)', 'text'],
            ['latitude', 'Latitude', 'text'],
            ['longitude', 'Longitude', 'text'],
        ];
    @endphp

    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Guia · Empresas</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ $business->name }}</h1>
                <p class="mt-2 text-sm text-slate-600">
                    {{ $business->osm_id ? "Importada do OpenStreetMap ({$business->osm_type} {$business->osm_id})" : 'Cadastrada pelo portal' }}
                    · {{ $business->is_claimed ? 'Reivindicada' : 'Não reivindicada' }}
                </p>
            </div>
            <a href="{{ route('admin.businesses.index') }}" class="inline-flex items-center justify-center rounded-md px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Voltar à lista</a>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-8 xl:grid-cols-3">
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 xl:col-span-2">
                <form method="POST" action="{{ route('admin.businesses.update', $business) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
                            <select id="status" name="status" class="{{ $inputClass }}">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', $business->status->value) === $status->value)>{{ $status->label() }}</option>
                                @endforeach
                            </select>
                            <p class="mt-2 text-xs text-slate-500">Só empresas publicadas aparecem no guia.</p>
                            @error('status')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="category_id" class="block text-sm font-medium text-slate-700">Categoria</label>
                            <select id="category_id" name="category_id" class="{{ $inputClass }}">
                                <option value="">Sem categoria</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $business->category_id) == $category->id)>
                                        {{ $category->name }}{{ $category->is_active ? '' : ' (inativa)' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-slate-700">Descrição</label>
                        <textarea id="description" name="description" rows="4" class="{{ $inputClass }}">{{ old('description', $business->description) }}</textarea>
                        @error('description')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="border-t border-slate-200 pt-6 space-y-4">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800">Logo</h3>
                            <p class="mt-1 text-xs text-slate-500">Imagem principal da empresa (JPG, PNG ou WebP, até 5 MB).</p>
                        </div>

                        @if ($business->logo_path)
                            <div class="flex items-center gap-4">
                                <img src="{{ $business->logoUrl() }}" alt="Logo atual de {{ $business->name }}" class="h-20 w-20 rounded-lg border border-slate-200 object-cover bg-slate-50">
                                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                                    <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500" @checked(old('remove_logo'))>
                                    Remover logo
                                </label>
                            </div>
                        @endif

                        <div>
                            <label for="logo" class="block text-sm font-medium text-slate-700">{{ $business->logo_path ? 'Trocar logo' : 'Enviar logo' }}</label>
                            <input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-slate-600 file:mr-4 file:rounded-md file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                            @error('logo')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="border-t border-slate-200 pt-6 space-y-4">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800">Fotos da empresa</h3>
                            <p class="mt-1 text-xs text-slate-500">Adicione até 8 fotos da galeria (JPG, PNG ou WebP, até 5 MB cada). Marque as fotos que deseja remover.</p>
                        </div>

                        @if ($business->images->isNotEmpty())
                            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                                @foreach ($business->images as $image)
                                    <label class="group relative block cursor-pointer">
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->path) }}" alt="{{ $image->alt_text ?: 'Foto da empresa' }}" class="h-28 w-full rounded-lg border border-slate-200 object-cover bg-slate-50">
                                        <span class="mt-2 flex items-center gap-2 text-xs text-slate-600">
                                            <input type="checkbox" name="remove_gallery[]" value="{{ $image->id }}" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500" @checked(in_array($image->id, old('remove_gallery', [])))>
                                            Remover
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        @endif

                        <div>
                            <label for="gallery" class="block text-sm font-medium text-slate-700">Adicionar fotos</label>
                            <input id="gallery" name="gallery[]" type="file" multiple accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-slate-600 file:mr-4 file:rounded-md file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                            @error('gallery')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                            @error('gallery.*')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        @foreach ($textFields as [$field, $label, $type])
                            <div @class(['sm:col-span-2' => $field === 'name'])>
                                <label for="{{ $field }}" class="block text-sm font-medium text-slate-700">{{ $label }}</label>
                                <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $business->{$field}) }}" @required($field === 'name') class="{{ $inputClass }}">
                                @error($field)<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-slate-200 pt-6">
                        <x-business-hours-editor :business="$business" />
                    </div>

                    <div>
                        <label for="opening_hours" class="block text-sm font-medium text-slate-700">Observações / horário em texto (fallback)</label>
                        <textarea id="opening_hours" name="opening_hours" rows="3" class="{{ $inputClass }}" placeholder="Ex.: Fechado em feriados municipais, horário especial em dezembro...">{{ old('opening_hours', $business->opening_hours) }}</textarea>
                        <p class="mt-2 text-xs text-slate-500">Este texto é usado como fallback quando não houver horário estruturado, e também pode complementar observações.</p>
                        @error('opening_hours')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800">Salvar alterações</button>
                        @if ($business->status === \App\Enums\BusinessStatus::PUBLISHED)
                            <a href="{{ route('guide.show', $business) }}" class="inline-flex items-center justify-center gap-2 rounded-md px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"><x-admin.icon name="eye" class="h-5 w-5" />Ver no guia</a>
                        @endif
                    </div>
                </form>
            </section>

            <div class="space-y-8">
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-base font-semibold text-slate-900">Responsáveis</h2>
                    <ul class="mt-4 space-y-3 text-sm">
                        @forelse ($business->responsibles as $responsible)
                            <li>
                                <p class="font-medium text-slate-900">{{ $responsible->name }}</p>
                                <p class="text-slate-500">{{ $responsible->email }} · {{ $responsible->pivot->role }}</p>
                            </li>
                        @empty
                            <li class="text-slate-500">Nenhum responsável vinculado.</li>
                        @endforelse
                    </ul>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-semibold text-slate-900">Reivindicações</h2>
                        <a href="{{ route('admin.claims.index') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">Ver todas</a>
                    </div>
                    <ul class="mt-4 space-y-3 text-sm">
                        @forelse ($business->claims as $claim)
                            <li>
                                <p class="font-medium text-slate-900">{{ $claim->responsible_name }} · {{ $claimLabels[$claim->status->value] }}</p>
                                <p class="text-slate-500">{{ $claim->user?->email }} · {{ $claim->created_at->format('d/m/Y') }}</p>
                            </li>
                        @empty
                            <li class="text-slate-500">Nenhuma reivindicação recebida.</li>
                        @endforelse
                    </ul>
                </section>

                <section class="rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
                    <h2 class="text-base font-semibold text-slate-900">Apagar empresa</h2>
                    @if ($business->is_claimed)
                        <p class="mt-2 text-sm text-slate-600">Esta empresa é reivindicada e tem responsável, por isso não pode ser apagada. Para tirá-la do ar, mude o status para Inativa.</p>
                    @else
                        <p class="mt-2 text-sm text-slate-600">Remove a empresa do guia de vez. Não dá para desfazer.</p>
                        <form method="POST" action="{{ route('admin.businesses.destroy', $business) }}" onsubmit="return confirm('Apagar esta empresa? Não dá para desfazer.')" class="mt-4">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="from" value="edit">
                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-md bg-white px-4 py-2.5 text-sm font-semibold text-red-600 ring-1 ring-inset ring-red-200 transition hover:bg-red-50"><x-admin.icon name="trash" class="h-5 w-5" />Apagar empresa</button>
                        </form>
                    @endif
                </section>
            </div>
        </div>
    </div>
</x-admin-layout>
