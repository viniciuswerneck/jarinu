<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title.' · Portal de Jarinu' : 'Portal de Jarinu' }}</title>
        <meta name="description" content="Acesse sua conta no Portal de Jarinu para acompanhar serviços, classificados e informações da cidade.">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <a href="#conteudo-principal" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-md focus:bg-brand-700 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
            Ir para o conteúdo principal
        </a>

        <div class="flex min-h-screen flex-col bg-slate-50">
            <x-public.navbar />

            <main id="conteudo-principal" class="flex flex-1 items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
                <div class="w-full max-w-md">
                    <div class="mb-8 text-center">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-3" aria-label="Portal de Jarinu, página inicial">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-brand-800 text-sm font-bold tracking-tight text-white shadow-sm shadow-brand-900/20">PJ</span>
                            <span class="flex flex-col text-left leading-none">
                                <span class="text-[0.7rem] font-semibold uppercase tracking-[0.24em] text-brand-700">Portal</span>
                                <span class="text-lg font-bold tracking-tight text-slate-900">Jarinu</span>
                            </span>
                        </a>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                        {{ $slot }}
                    </div>
                </div>
            </main>

            <x-public.footer />
        </div>
    </body>
</html>
