<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#fbf8f1">
        <meta name="color-scheme" content="light">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title.' · Tem em Jarinu' : 'Tem em Jarinu' }}</title>
        <x-favicons />
        <meta name="description" content="Tem em Jarinu — guia de comércios, agenda, classificados e história da cidade em um só lugar.">
        <link rel="alternate" type="application/rss+xml" title="{{ config('app.name', 'Tem em Jarinu') }}" href="{{ route('feed') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:500,600,700|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <x-public.analytics />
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
        </div>
    </body>
</html>
