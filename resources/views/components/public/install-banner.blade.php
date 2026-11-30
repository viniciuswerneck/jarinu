{{-- Sugestão de instalar o app no celular: no máximo uma vez por dia, com opção de fechar. --}}
<div
    data-install-banner
    x-data="{
        open: false,
        canInstall: !! window.__installPrompt,
        ios: /iphone|ipad|ipod/i.test(navigator.userAgent),
        showTip: false,
        init() {
            const mobile = window.matchMedia('(pointer: coarse)').matches && window.matchMedia('(max-width: 1023px)').matches;
            const installed = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
            if (! mobile || installed) { return; }

            let dismissedAt = 0;
            try { dismissedAt = Number(localStorage.getItem('tem-install-dismissed-at')) || 0; } catch (e) {}
            if (Date.now() - dismissedAt < 24 * 60 * 60 * 1000) { return; }

            setTimeout(() => {
                // Não empilha com o aviso de cookies: se ele estiver aberto, fica para a próxima visita.
                const consent = document.getElementById('aviso-cookies');
                if (consent && consent.offsetParent !== null) { return; }
                this.open = this.canInstall || this.ios;
            }, 4000);
        },
        close() {
            try { localStorage.setItem('tem-install-dismissed-at', String(Date.now())); } catch (e) {}
            this.open = false;
        },
        async install() {
            if (! window.__installPrompt) { this.showTip = true; return; }
            window.__installPrompt.prompt();
            await window.__installPrompt.userChoice;
            window.__installPrompt = null;
            this.close();
        },
    }"
    @app-installable.window="canInstall = true"
    @app-installed.window="open = false"
    x-show="open"
    x-cloak
    x-transition.opacity
    role="dialog"
    aria-label="Instalar o app Tem em Jarinu"
    class="fixed inset-x-0 bottom-0 z-[55] p-3"
>
    <div class="mx-auto flex max-w-md items-start gap-3 rounded-3xl bg-white p-4 shadow-2xl shadow-brand-950/25 ring-1 ring-black/10">
        <img src="/icon-192.png" alt="" class="h-12 w-12 shrink-0 rounded-2xl">
        <div class="min-w-0 flex-1">
            <p class="text-sm font-semibold text-brand-950">Instale o Tem em Jarinu</p>
            <p class="mt-0.5 text-sm leading-5 text-slate-600" x-show="! showTip">Abra o guia da cidade direto da tela inicial, mais rápido e até sem internet.</p>
            <p class="mt-0.5 text-sm leading-5 text-slate-600" x-show="showTip" x-cloak>Toque em <strong>Compartilhar</strong> (o quadrado com a seta) e depois em <strong>Adicionar à Tela de Início</strong>.</p>
            <button type="button" x-show="! showTip" @click="canInstall ? install() : (showTip = true)" class="press mt-3 inline-flex items-center justify-center rounded-full bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">Instalar</button>
        </div>
        <button type="button" @click="close()" aria-label="Fechar sugestão de instalação" class="-m-1 rounded-full p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
        </button>
    </div>
</div>
