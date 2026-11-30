@props(['variant' => 'footer'])

{{-- Só aparece quando o navegador permite instalar (Android/desktop) ou no iPhone fora do app. --}}
<div
    data-install-app
    x-data="{
        canInstall: !! window.__installPrompt,
        installed: window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true,
        ios: /iphone|ipad|ipod/i.test(navigator.userAgent),
        showTip: false,
        async install() {
            if (! window.__installPrompt) { return; }
            window.__installPrompt.prompt();
            await window.__installPrompt.userChoice;
            window.__installPrompt = null;
            this.canInstall = false;
        },
    }"
    @app-installable.window="canInstall = true"
    @app-installed.window="canInstall = false; installed = true"
    x-show="! installed && (canInstall || ios)"
    x-cloak
    {{ $attributes }}
>
    <button type="button"
        @click="canInstall ? install() : (showTip = ! showTip)"
        class="{{ $variant === 'menu'
            ? 'flex w-full items-center gap-2 rounded-md px-3 py-2 text-left text-base font-semibold text-brand-800 hover:bg-slate-50'
            : 'inline-flex items-center gap-2 transition hover:text-white' }}">
        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
        Instalar app
    </button>
    <p x-show="showTip" x-cloak class="{{ $variant === 'menu' ? 'px-3 pb-2 text-sm text-slate-600' : 'mt-2 max-w-xs text-xs leading-5 text-brand-100/80' }}">
        No iPhone: toque em <strong>Compartilhar</strong> (o quadrado com a seta) e depois em <strong>Adicionar à Tela de Início</strong>.
    </p>
</div>
