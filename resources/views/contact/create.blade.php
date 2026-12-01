<x-public-layout>
    <x-slot:title>Contato</x-slot:title>

    <x-public.page-hero eyebrow="Contato" icon="envelope" title="Fale com a gente" description="Dúvidas, sugestões, problemas no site ou algo sobre sua empresa no guia: escreva e respondemos no seu e-mail." />

    <section class="py-12 sm:py-16">
        <div class="mx-auto grid max-w-5xl gap-8 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div class="min-w-0 lg:col-span-2">
                @if (session('status'))
                    <div class="flash-in mb-6 rounded-2xl border border-brand-200 bg-brand-50 px-5 py-4 text-sm font-medium text-brand-800">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-5 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5 sm:p-8">
                    @csrf

                    {{-- Campo para robôs: escondido de pessoas e de leitores de tela. --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Não preencha este campo</label>
                        <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-brand-950">Nome</label>
                            <input id="name" type="text" name="name" maxlength="100" required autocomplete="name" value="{{ old('name', auth()->user()?->name) }}" class="mt-2 block w-full rounded-xl border-slate-200 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-semibold text-brand-950">E-mail</label>
                            <input id="email" type="email" name="email" maxlength="150" required autocomplete="email" value="{{ old('email', auth()->user()?->email) }}" class="mt-2 block w-full rounded-xl border-slate-200 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                    </div>

                    <fieldset>
                        <legend class="block text-sm font-semibold text-brand-950">Assunto</legend>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($subjects as $subject)
                                <label class="cursor-pointer">
                                    <input type="radio" name="subject" value="{{ $subject->value }}" @checked(old('subject', $defaultSubject) === $subject->value) required class="peer sr-only">
                                    <span class="inline-flex items-center rounded-full bg-white px-4 py-2 text-sm font-medium text-slate-700 ring-1 ring-inset ring-slate-200 transition-colors hover:bg-slate-50 peer-checked:bg-brand-700 peer-checked:text-white peer-checked:ring-brand-700 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500 peer-focus-visible:ring-offset-2">{{ $subject->label() }}</span>
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                    </fieldset>

                    <div>
                        <label for="message" class="block text-sm font-semibold text-brand-950">Mensagem</label>
                        <textarea id="message" name="message" rows="6" minlength="10" maxlength="3000" required class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">{{ old('message') }}</textarea>
                        <x-input-error :messages="$errors->get('message')" class="mt-2" />
                    </div>

                    <div class="flex flex-wrap items-center gap-4">
                        <button type="submit" class="press inline-flex items-center justify-center rounded-full bg-brand-700 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">Enviar mensagem</button>
                        <p class="text-xs text-slate-500">Usamos seu e-mail só para responder. Veja a <a href="{{ route('pages.show', 'privacidade') }}" class="underline hover:text-slate-700">política de privacidade</a>.</p>
                    </div>
                </form>
            </div>

            <aside class="space-y-4 text-sm leading-6 text-slate-600">
                <div class="rounded-3xl bg-sun-50 p-6 ring-1 ring-sun-200">
                    <h2 class="font-semibold text-brand-950">Dados errados em um comércio?</h2>
                    <p class="mt-2">Na página do comércio, use "Estes dados estão corretos?". O aviso chega direto para quem cuida do guia.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 ring-1 ring-black/5">
                    <h2 class="font-semibold text-brand-950">Assuntos da Prefeitura</h2>
                    <p class="mt-2">O Tem em Jarinu não é o site oficial da Prefeitura. Para serviços públicos, veja <a href="{{ route('pages.show', 'servicos') }}" class="font-semibold text-brand-700 underline hover:text-brand-800">Serviços da Prefeitura</a>.</p>
                </div>
            </aside>
        </div>
    </section>
</x-public-layout>
