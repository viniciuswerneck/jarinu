@php($correctionErrors = $errors->getBag('correction'))
<div id="dados-corretos" class="scroll-mt-40 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5"
     x-data="{ answer: {{ $correctionErrors->any() ? "'no'" : 'null' }} }">
    @if (session('correction_status'))
        <p class="flash-in rounded-2xl bg-brand-50 px-4 py-3 text-sm font-medium text-brand-800 ring-1 ring-brand-200">{{ session('correction_status') }}</p>
    @else
        <h2 class="text-lg font-semibold text-brand-950">Estes dados estão corretos?</h2>
        <div class="mt-4 flex gap-3" x-show="answer === null">
            <button type="button" @click="answer = 'yes'" class="press inline-flex flex-1 items-center justify-center rounded-full bg-cream px-5 py-2.5 text-sm font-semibold text-brand-900 ring-1 ring-cream-200 hover:bg-cream-200">Sim</button>
            <button type="button" @click="answer = 'no'; $nextTick(() => $refs.message.focus())" class="press inline-flex flex-1 items-center justify-center rounded-full bg-cream px-5 py-2.5 text-sm font-semibold text-brand-900 ring-1 ring-cream-200 hover:bg-cream-200">Não</button>
        </div>
        <p x-show="answer === 'yes'" x-cloak class="mt-3 text-sm text-slate-600">Obrigado! Isso ajuda outros moradores.</p>

        <form method="POST" action="{{ route('guide.corrections.store', $business) }}" x-show="answer === 'no'" x-cloak class="mt-4 space-y-3">
            @csrf
            <div>
                <label for="correction-message" class="block text-sm font-semibold text-brand-950">O que está errado?</label>
                <textarea id="correction-message" x-ref="message" name="message" rows="4" minlength="10" maxlength="2000" required class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" placeholder="Ex.: o telefone mudou, o endereço está errado, o comércio fechou...">{{ old('message') }}</textarea>
                <x-input-error :messages="$correctionErrors->get('message')" class="mt-2" />
            </div>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                <div>
                    <label for="correction-name" class="block text-sm font-medium text-slate-700">Seu nome <span class="text-slate-500">(opcional)</span></label>
                    <input id="correction-name" type="text" name="name" maxlength="100" value="{{ old('name', auth()->user()?->name) }}" class="mt-1 block w-full rounded-xl border-slate-200 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    <x-input-error :messages="$correctionErrors->get('name')" class="mt-2" />
                </div>
                <div>
                    <label for="correction-contact" class="block text-sm font-medium text-slate-700">E-mail ou telefone <span class="text-slate-500">(opcional)</span></label>
                    <input id="correction-contact" type="text" name="contact" maxlength="150" value="{{ old('contact') }}" class="mt-1 block w-full rounded-xl border-slate-200 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    <x-input-error :messages="$correctionErrors->get('contact')" class="mt-2" />
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="press inline-flex items-center justify-center rounded-full bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">Enviar correção</button>
                <button type="button" @click="answer = null" class="text-sm font-medium text-slate-500 hover:text-slate-700">Cancelar</button>
            </div>
        </form>
    @endif
</div>
