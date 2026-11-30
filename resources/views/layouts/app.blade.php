<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#fbf8f1">
        <meta name="color-scheme" content="light">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex">

        <title>{{ isset($title) ? $title.' · Tem em Jarinu' : 'Minha conta · Tem em Jarinu' }}</title>
        <x-favicons />

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:500,600,700|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="site font-sans text-slate-900 antialiased">
        <a href="#conteudo-principal" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-md focus:bg-brand-700 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
            Ir para o conteúdo principal
        </a>

        @php
            $accountTabs = [
                ['label' => 'Visão geral', 'route' => 'dashboard', 'active' => request()->routeIs('dashboard')],
                ['label' => 'Meus anúncios', 'route' => 'dashboard.classifieds.index', 'active' => request()->routeIs('dashboard.classifieds.*')],
                ['label' => 'Minhas empresas', 'route' => 'dashboard.businesses.index', 'active' => request()->routeIs('dashboard.businesses.*')],
                ['label' => 'Meu perfil', 'route' => 'profile.edit', 'active' => request()->routeIs('profile.*')],
            ];
        @endphp

        <div class="flex min-h-svh flex-col bg-cream">
            <x-public.navbar />

            <div class="border-b border-slate-200 bg-white">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="pt-8">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Minha conta</p>
                        @isset($header)
                            <div class="mt-2 text-slate-950 [&_h2]:text-2xl [&_h2]:font-bold [&_h2]:tracking-tight [&_h2]:text-slate-950 [&_h2]:sm:text-3xl">
                                {{ $header }}
                            </div>
                        @endisset
                    </div>
                    <nav class="-mb-px mt-6 flex gap-6 overflow-x-auto" aria-label="Áreas da conta">
                        @foreach ($accountTabs as $tab)
                            <a href="{{ route($tab['route']) }}" @if ($tab['active']) aria-current="page" @endif class="{{ $tab['active'] ? 'border-brand-700 text-brand-800' : 'border-transparent text-slate-600 hover:border-slate-300 hover:text-slate-900' }} whitespace-nowrap border-b-2 pb-3 text-sm font-semibold transition">{{ $tab['label'] }}</a>
                        @endforeach
                    </nav>
                </div>
            </div>

            <main id="conteudo-principal" class="flex-1">
                {{ $slot }}
            </main>

            <x-public.footer />
        </div>
    </body>
</html>
