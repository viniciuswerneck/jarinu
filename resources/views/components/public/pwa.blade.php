{{-- Captura o convite de instalação cedo (antes do Alpine) e registra o service worker. --}}
<script>
    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        window.__installPrompt = event;
        window.dispatchEvent(new CustomEvent('app-installable'));
    });
    window.addEventListener('appinstalled', () => {
        window.__installPrompt = null;
        window.dispatchEvent(new CustomEvent('app-installed'));
    });
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
    }
</script>
