@if (preg_match('/^G-[A-Z0-9]{4,20}$/', (string) config('services.google_analytics.id')))
    <div
        data-cookie-consent
        x-data="{
            open: false,
            init() {
                try { this.open = ! localStorage.getItem('tem-cookie-consent'); } catch (e) { this.open = true; }
                window.addEventListener('open-cookie-consent', () => this.open = true);
            },
            choose(value) {
                try { localStorage.setItem('tem-cookie-consent', value); } catch (e) {}
                if (typeof gtag === 'function') {
                    gtag('consent', 'update', { 'analytics_storage': value });
                }
                this.open = false;
            },
        }"
        x-show="open"
        x-cloak
        role="region"
        aria-label="Aviso de cookies"
        class="fixed inset-x-0 bottom-0 z-[60] p-4 sm:p-6"
    >
        <div class="mx-auto flex max-w-3xl flex-col gap-4 rounded-3xl bg-white p-5 shadow-2xl shadow-brand-950/20 ring-1 ring-black/10 sm:flex-row sm:items-center">
            <p class="text-sm leading-6 text-slate-700">
                Usamos cookies de medição (Google Analytics) só para entender quais páginas são mais úteis. Nada de anúncios.
                <a href="{{ route('pages.show', 'privacidade') }}" class="font-semibold text-brand-700 underline hover:text-brand-800">Saiba mais</a>.
            </p>
            <div class="flex shrink-0 gap-2">
                <button type="button" @click="choose('denied')" class="press rounded-full px-4 py-2 text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Recusar</button>
                <button type="button" @click="choose('granted')" class="press rounded-full bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">Aceitar</button>
            </div>
        </div>
    </div>
@endif
