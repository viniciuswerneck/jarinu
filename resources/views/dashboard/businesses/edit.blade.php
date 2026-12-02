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

            <div class="bg-white overflow-hidden border border-slate-200 shadow-sm sm:rounded-2xl">
                <form method="POST" action="{{ route('dashboard.businesses.update', $business) }}" class="p-6 space-y-6">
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
