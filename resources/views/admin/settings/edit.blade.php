<x-admin-layout>
    <x-slot name="title">Configurações · Tem em Jarinu</x-slot>

    @php($inputClass = 'mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm')

    <div class="space-y-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Site</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Configurações</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Ajustes que valem para o site inteiro. Campos em branco usam o valor padrão do servidor.</p>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <section class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-base font-semibold text-slate-900">Contato e medição</h2>
                <div>
                    <label for="contact_email" class="block text-sm font-medium text-slate-700">E-mail que recebe o contato</label>
                    <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email', $settings['contact_email']) }}" placeholder="{{ $envContactEmail }}" class="{{ $inputClass }}">
                    <p class="mt-2 text-xs text-slate-500">Para onde vão as mensagens do formulário /contato. Em branco: {{ $envContactEmail ?: 'nenhum' }}.</p>
                    @error('contact_email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="google_analytics_id" class="block text-sm font-medium text-slate-700">ID do Google Analytics</label>
                    <input id="google_analytics_id" name="google_analytics_id" type="text" value="{{ old('google_analytics_id', $settings['google_analytics_id']) }}" placeholder="{{ $envAnalyticsId ?: 'G-ABC123XYZ' }}" class="{{ $inputClass }} sm:max-w-xs">
                    <p class="mt-2 text-xs text-slate-500">Medição só depois que o visitante aceita os cookies. Em branco e sem valor no servidor, nada é medido.</p>
                    @error('google_analytics_id')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </section>

            <section class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Redes do Tem em Jarinu</h2>
                    <p class="mt-1 text-sm text-slate-600">Aparecem no rodapé do site quando preenchidas.</p>
                </div>
                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="instagram_url" class="block text-sm font-medium text-slate-700">Instagram</label>
                        <input id="instagram_url" name="instagram_url" type="url" value="{{ old('instagram_url', $settings['instagram_url']) }}" placeholder="https://instagram.com/..." class="{{ $inputClass }}">
                        @error('instagram_url')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="facebook_url" class="block text-sm font-medium text-slate-700">Facebook</label>
                        <input id="facebook_url" name="facebook_url" type="url" value="{{ old('facebook_url', $settings['facebook_url']) }}" placeholder="https://facebook.com/..." class="{{ $inputClass }}">
                        @error('facebook_url')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="whatsapp" class="block text-sm font-medium text-slate-700">WhatsApp</label>
                        <input id="whatsapp" name="whatsapp" type="tel" value="{{ old('whatsapp', $settings['whatsapp']) }}" placeholder="(11) 99999-0000" class="{{ $inputClass }}">
                        @error('whatsapp')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <section class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-base font-semibold text-slate-900">Aviso no topo do site</h2>
                <div class="flex items-start gap-3">
                    <input type="hidden" name="announcement_enabled" value="0">
                    <input id="announcement_enabled" name="announcement_enabled" type="checkbox" value="1" @checked(old('announcement_enabled', $settings['announcement_enabled'])) class="mt-1 h-4 w-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500">
                    <div>
                        <label for="announcement_enabled" class="text-sm font-medium text-slate-700">Mostrar aviso</label>
                        <p class="text-xs text-slate-500">Uma faixa verde no topo de todas as páginas públicas.</p>
                    </div>
                </div>
                <div>
                    <label for="announcement_text" class="block text-sm font-medium text-slate-700">Texto do aviso</label>
                    <input id="announcement_text" name="announcement_text" type="text" maxlength="160" value="{{ old('announcement_text', $settings['announcement_text']) }}" placeholder="Ex.: Site em fase de testes — encontrou algo errado? Fale com a gente." class="{{ $inputClass }}">
                    @error('announcement_text')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </section>

            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-md bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">Salvar configurações</button>
            </div>
        </form>
    </div>
</x-admin-layout>
