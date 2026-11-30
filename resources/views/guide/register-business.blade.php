<x-public-layout>
    <x-slot:title>Cadastrar empresa</x-slot:title>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Guia</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Cadastrar nova empresa</h1>
            <p class="mt-3 text-sm leading-6 text-slate-600">
                Não encontrou sua empresa no guia? O cadastro é <strong class="font-semibold text-slate-900">gratuito</strong>. Envie os dados para análise e o perfil será publicado após aprovação do administrador.
            </p>
        </div>
    </section>

    <section class="py-12 sm:py-14">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <form method="POST" action="{{ route('businesses.register.store') }}" class="space-y-8">
                    @csrf

                    <div class="space-y-6">
                        <h2 class="text-lg font-semibold text-slate-900">Dados da empresa</h2>

                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700">Nome da empresa</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                            @error('name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="category_id" class="block text-sm font-medium text-slate-700">Categoria</label>
                            <select id="category_id" name="category_id" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                <option value="">Selecione uma categoria</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-slate-700">Descrição</label>
                            <textarea id="description" name="description" rows="4" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">{{ old('description') }}</textarea>
                            @error('description')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label for="address" class="block text-sm font-medium text-slate-700">Endereço</label>
                                <input id="address" name="address" type="text" value="{{ old('address') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                @error('address')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="neighborhood" class="block text-sm font-medium text-slate-700">Bairro</label>
                                <input id="neighborhood" name="neighborhood" type="text" value="{{ old('neighborhood') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                @error('neighborhood')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-slate-700">Telefone</label>
                                <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" value="{{ old('phone') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                @error('phone')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="whatsapp" class="block text-sm font-medium text-slate-700">WhatsApp</label>
                                <input id="whatsapp" name="whatsapp" type="tel" inputmode="tel" autocomplete="tel" value="{{ old('whatsapp') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                @error('whatsapp')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-700">E-mail da empresa</label>
                                <input id="email" name="email" type="email" autocomplete="email" autocapitalize="none" value="{{ old('email') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="website" class="block text-sm font-medium text-slate-700">Site</label>
                                <input id="website" name="website" type="url" value="{{ old('website') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm" placeholder="https://">
                                @error('website')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6 border-t border-slate-200 pt-8">
                        <h2 class="text-lg font-semibold text-slate-900">Responsável pela solicitação</h2>

                        <div>
                            <label for="responsible_name" class="block text-sm font-medium text-slate-700">Nome do responsável</label>
                            <input id="responsible_name" name="responsible_name" type="text" value="{{ old('responsible_name', auth()->user()->name) }}" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                            @error('responsible_name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label for="responsible_email" class="block text-sm font-medium text-slate-700">E-mail do responsável</label>
                                <input id="responsible_email" name="responsible_email" type="email" autocomplete="email" autocapitalize="none" value="{{ old('responsible_email', auth()->user()->email) }}" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                @error('responsible_email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="responsible_phone" class="block text-sm font-medium text-slate-700">Telefone do responsável</label>
                                <input id="responsible_phone" name="responsible_phone" type="tel" inputmode="tel" autocomplete="tel" value="{{ old('responsible_phone') }}" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">
                                @error('responsible_phone')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label for="proof" class="block text-sm font-medium text-slate-700">Comprovação</label>
                            <textarea id="proof" name="proof" rows="3" required class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm" placeholder="Ex.: CNPJ, telefone comercial, e-mail do negócio ou outro dado validável">{{ old('proof') }}</textarea>
                            @error('proof')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-slate-700">Mensagem (opcional)</label>
                            <textarea id="message" name="message" rows="3" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">{{ old('message') }}</textarea>
                            @error('message')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">
                            Enviar para análise
                        </button>
                        <a href="{{ route('guide.index') }}" class="inline-flex items-center justify-center rounded-md px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-public-layout>
