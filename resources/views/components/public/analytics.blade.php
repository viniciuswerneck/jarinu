@php
    $gaId = (string) config('services.google_analytics.id');
    $gaId = preg_match('/^G-[A-Z0-9]{4,20}$/', $gaId) ? $gaId : null;
@endphp

@if ($gaId)
    {{-- Consent Mode v2: nada de cookies de medição até a pessoa aceitar (LGPD). --}}
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('consent', 'default', {
            'analytics_storage': 'denied',
            'ad_storage': 'denied',
            'ad_user_data': 'denied',
            'ad_personalization': 'denied'
        });
        try {
            if (localStorage.getItem('tem-cookie-consent') === 'granted') {
                gtag('consent', 'update', { 'analytics_storage': 'granted' });
            }
        } catch (e) {}
        gtag('js', new Date());
        gtag('config', '{{ $gaId }}', { 'anonymize_ip': true });
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
@endif
