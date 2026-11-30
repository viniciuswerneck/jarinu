<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Painel Administrativo · Tem em Jarinu' }}</title>
        <x-favicons />

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:500,600,700|plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <a href="#conteudo-admin" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-md focus:bg-brand-700 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
            Ir para o conteúdo principal
        </a>

        <div
            x-data="{
                sidebarOpen: false,
                collapsed: (() => { try { return localStorage.getItem('admin-sidebar-collapsed') === '1'; } catch (e) { return false; } })(),
                toggleSidebar() {
                    if (window.matchMedia('(min-width: 1024px)').matches) {
                        this.collapsed = ! this.collapsed;
                        try { localStorage.setItem('admin-sidebar-collapsed', this.collapsed ? '1' : '0'); } catch (e) {}
                    } else {
                        this.sidebarOpen = true;
                    }
                },
            }"
            class="min-h-screen bg-slate-100 lg:flex"
        >
            <div
                x-show="sidebarOpen"
                x-cloak
                x-transition.opacity
                class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"
                @click="sidebarOpen = false"
                aria-hidden="true"
            ></div>

            <x-admin.sidebar />

            <div class="flex min-w-0 flex-1 flex-col">
                <x-admin.topbar />

                <main id="conteudo-admin" class="flex-1 px-4 py-8 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-7xl">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
