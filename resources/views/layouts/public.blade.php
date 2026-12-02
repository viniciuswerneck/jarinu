<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-PF47H2PK"></script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());
        </script>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php
            $pageTitle = isset($title) && trim((string) $title) !== '' ? trim((string) $title).' · Tem em Jarinu' : 'Tem em Jarinu';
            $pageDescription = isset($description) && trim((string) $description) !== ''
                ? \Illuminate\Support\Str::limit(trim(strip_tags((string) $description)), 200)
                : 'Tem em Jarinu — guia de comércios, agenda, classificados e história da cidade em um só lugar.';
            $pageImage = isset($ogImage) && trim((string) $ogImage) !== '' ? trim((string) $ogImage) : url('/og-image.png');
            $pageImageAlt = isset($ogImageAlt) && trim((string) $ogImageAlt) !== '' ? trim((string) $ogImageAlt) : 'Tem em Jarinu: tudo de Jarinu em um só lugar';
        @endphp
        <title>{{ $pageTitle }}</title>
        <x-favicons />
        <meta name="description" content="{{ $pageDescription }}">
        <link rel="canonical" href="{{ url()->current() }}">

        {{-- Prévia ao compartilhar (WhatsApp, Facebook, X) --}}
        <meta property="og:site_name" content="Tem em Jarinu">
        <meta property="og:locale" content="pt_BR">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ $pageDescription }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ $pageImage }}">
        <meta property="og:image:alt" content="{{ $pageImageAlt }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="{{ $pageImage }}">
        <link rel="alternate" type="application/rss+xml" title="{{ config('app.name', 'Tem em Jarinu') }}" href="{{ route('feed') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:500,600,700|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <x-public.analytics />
        <x-public.pwa />
    </head>
    <body class="site font-sans text-slate-900 antialiased">
        <a href="#conteudo-principal" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-md focus:bg-brand-700 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
            Ir para o conteúdo principal
        </a>

        <div class="flex min-h-svh flex-col bg-cream">
            @if ($announcement = \App\Models\Setting::announcement())
                <div class="bg-brand-800 px-4 py-2 text-center text-sm font-medium text-white" role="status">{{ $announcement }}</div>
            @endif
            <x-public.navbar />

            <main id="conteudo-principal" class="flex-1">
                {{ $slot }}
            </main>

            <x-public.footer />
            <x-public.cookie-consent />
            <x-public.install-banner />
        </div>
    </body>
</html>
