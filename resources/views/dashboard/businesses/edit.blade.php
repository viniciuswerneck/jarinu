<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Editar empresa: {{ $business->name }}
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard.businesses.posts.index', $business) }}" class="text-sm font-medium text-brand-700 hover:text-brand-800">Postagens</a>
                <a href="{{ route('dashboard.businesses.index') }}" class="text-sm font-medium text-brand-700 hover:text-brand-800">Voltar</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="flash-in rounded-md bg-green-50 p-4 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            @php
                $checklist = $business->profileCompletionChecklist();
                $completionPercent = $business->profileCompletionPercent();
                $missingCount = collect($checklist)->where('done', false)->count();
            @endphp

            <div @class([
                'overflow-hidden border shadow-sm sm:rounded-2xl',
                'bg-amber-50 border-amber-200' => $missingCount > 0,
                'bg-green-50 border-green-200' => $missingCount === 0,
            ])>
                <div class="p-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h3 @class(['text-base font-semibold', 'text-amber-950' => $missingCount > 0, 'text-green-950' => $missingCount === 0])>
                                @if ($missingCount === 0)
                                    Perfil completo
                                @else
                                    Complete o perfil da sua empresa
                                @endif
                            </h3>
                            <p @class(['mt-1 text-sm', 'text-amber-800' => $missingCount > 0, 'text-green-800' => $missingCount === 0])>
                                @if ($missingCount === 0)
                                    Sua empresa está com as informações principais preenchidas. Isso ajuda clientes a encontrar e confiar no seu negócio.
                                @else
                                    Perfis completos aparecem com mais confiança para quem busca no Tem em Jarinu. Faltam {{ $missingCount }} {{ $missingCount === 1 ? 'item' : 'itens' }}.
                                @endif
                            </p>
                        </div>
                        <div class="shrink-0 text-left sm:text-right">
                            <div @class(['text-2xl font-bold', 'text-amber-900' => $missingCount > 0, 'text-green-900' => $missingCount === 0])>{{ $completionPercent }}%</div>
                            <div @class(['text-xs font-medium uppercase tracking-wide', 'text-amber-700' => $missingCount > 0, 'text-green-700' => $missingCount === 0])>completo</div>
                        </div>
                    </div>

                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/70 ring-1 ring-black/5">
                        <div @class(['h-full rounded-full transition-all', 'bg-amber-500' => $missingCount > 0, 'bg-green-500' => $missingCount === 0]) style="width: {{ $completionPercent }}%"></div>
                    </div>

                    @if ($missingCount > 0)
                        <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                            @foreach ($checklist as $item)
                                <li class="flex items-start gap-2 text-sm">
                                    @if ($item['done'])
                                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700" aria-hidden="true">
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.2 7.25a1 1 0 0 1-1.42 0l-3.8-3.8a1 1 0 1 1 1.42-1.415l3.09 3.09 6.49-6.535a1 1 0 0 1 1.414-.004Z" clip-rule="evenodd"/></svg>
                                        </span>
                                        <span class="text-slate-600"><span class="font-medium text-slate-800">{{ $item['label'] }}</span></span>
                                    @else
                                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-700" aria-hidden="true">
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5"><path d="M10 3a1 1 0 0 1 1 1v5h5a1 1 0 1 1 0 2h-5v5a1 1 0 1 1-2 0v-5H4a1 1 0 1 1 0-2h5V4a1 1 0 0 1 1-1Z"/></svg>
                                        </span>
                                        <span class="text-slate-700"><span class="font-medium text-slate-900">{{ $item['label'] }}</span> <span class="text-slate-500">— {{ $item['hint'] }}</span></span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden border border-slate-200 shadow-sm sm:rounded-2xl">
                <form method="POST" action="{{ route('dashboard.businesses.update', $business) }}" enctype="multipart/form-data" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" value="Nome da empresa" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $business->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="category_id" value="Categoria" />
                        <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                            <option value="">Selecione uma categoria</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $business->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Descrição" />
                        <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500">{{ old('description', $business->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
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
                            <x-input-label for="logo" value="{{ $business->logo_path ? 'Trocar logo' : 'Enviar logo' }}" />
                            <input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm text-slate-600 file:mr-4 file:rounded-md file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                            <x-input-error :messages="$errors->get('logo')" class="mt-2" />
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
                            <x-input-label for="gallery" value="Adicionar fotos" />
                            <input id="gallery" name="gallery[]" type="file" multiple accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm text-slate-600 file:mr-4 file:rounded-md file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                            <x-input-error :messages="$errors->get('gallery')" class="mt-2" />
                            <x-input-error :messages="$errors->get('gallery.*')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <x-input-label for="phone" value="Telefone" />
                            <x-text-input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" class="mt-1 block w-full" :value="old('phone', $business->phone)" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="whatsapp" value="WhatsApp" />
                            <x-text-input id="whatsapp" name="whatsapp" type="tel" inputmode="tel" autocomplete="tel" class="mt-1 block w-full" :value="old('whatsapp', $business->whatsapp)" />
                            <x-input-error :messages="$errors->get('whatsapp')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <x-input-label for="email" value="E-mail" />
                            <x-text-input id="email" name="email" type="email" autocomplete="email" autocapitalize="none" class="mt-1 block w-full" :value="old('email', $business->email)" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="website" value="Site" />
                            <x-text-input id="website" name="website" type="url" class="mt-1 block w-full" :value="old('website', $business->website)" />
                            <x-input-error :messages="$errors->get('website')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <x-input-label for="instagram" value="Instagram" />
                            <x-text-input id="instagram" name="instagram" type="text" class="mt-1 block w-full" :value="old('instagram', $business->instagram)" />
                            <x-input-error :messages="$errors->get('instagram')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="facebook" value="Facebook" />
                            <x-text-input id="facebook" name="facebook" type="text" class="mt-1 block w-full" :value="old('facebook', $business->facebook)" />
                            <x-input-error :messages="$errors->get('facebook')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="address" value="Endereço" />
                        <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $business->address)" />
                        <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </div>

                    <div class="grid gap-6 sm:grid-cols-3">
                        <div>
                            <x-input-label for="neighborhood" value="Bairro" />
                            <x-text-input id="neighborhood" name="neighborhood" type="text" class="mt-1 block w-full" :value="old('neighborhood', $business->neighborhood)" />
                            <x-input-error :messages="$errors->get('neighborhood')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="city" value="Cidade" />
                            <x-text-input id="city" name="city" type="text" class="mt-1 block w-full" :value="old('city', $business->city)" />
                            <x-input-error :messages="$errors->get('city')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="state" value="UF" />
                            <x-text-input id="state" name="state" type="text" class="mt-1 block w-full" :value="old('state', $business->state)" maxlength="2" />
                            <x-input-error :messages="$errors->get('state')" class="mt-2" />
                        </div>
                    </div>

                    <div class="border-t border-slate-200 pt-6">
                        <x-business-hours-editor :business="$business" />
                    </div>

                    <div>
                        <x-input-label for="opening_hours" value="Observações / horário em texto (fallback)" />
                        <textarea id="opening_hours" name="opening_hours" rows="3" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500" placeholder="Ex.: Fechado em feriados municipais, horário especial em dezembro...">{{ old('opening_hours', $business->opening_hours) }}</textarea>
                        <p class="mt-2 text-xs text-slate-500">Este texto é usado como fallback quando não houver horário estruturado, e também pode complementar observações.</p>
                        <x-input-error :messages="$errors->get('opening_hours')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Salvar alterações</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
