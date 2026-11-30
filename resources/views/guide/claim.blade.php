<x-public-layout>
    <x-slot:title>Reivindicar empresa</x-slot:title>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Guia</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Reivindicar empresa</h1>
            <p class="mt-3 text-sm leading-6 text-slate-600">
                Solicite a responsabilidade pelo perfil de <span class="font-semibold text-slate-900">{{ $business->name }}</span>. Nossa equipe vai analisar a comprovação antes de liberar a edição.
            </p>
        </div>
    </section>

    <section class="py-12 sm:py-14">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <form method="POST" action="{{ route('businesses.claims.store', $business) }}" class="space-y-6">
                    @csrf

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
                        <p class="mt-2 text-xs text-slate-500">Informe dados que ajudem a confirmar que você é responsável pela empresa.</p>
                        @error('proof')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-slate-700">Mensagem (opcional)</label>
                        <textarea id="message" name="message" rows="3" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">
                            Enviar solicitação
                        </button>
                        <a href="{{ route('guide.show', $business) }}" class="inline-flex items-center justify-center rounded-md px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-public-layout>
