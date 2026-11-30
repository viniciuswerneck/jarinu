<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/90">
    <div class="flex h-16 items-center gap-4 px-4 sm:px-6 lg:px-8">
        <button
            type="button"
            class="inline-flex items-center justify-center rounded-md p-2 text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700"
            data-sidebar-toggle
            @click="toggleSidebar()"
            aria-controls="menu-admin"
            :aria-expanded="(window.matchMedia('(min-width: 1024px)').matches ? ! collapsed : sidebarOpen).toString()"
            title="Mostrar ou ocultar o menu"
        >
            <span class="sr-only">Mostrar ou ocultar o menu administrativo</span>
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>

        <div class="min-w-0 flex-1">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-700">Administração</p>
            <p class="truncate text-sm font-semibold text-slate-900">Painel Administrativo</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="hidden rounded-md px-3 py-2 text-sm font-semibold text-slate-600 transition-colors hover:bg-slate-50 hover:text-slate-900 sm:inline-flex">
                Ver site
            </a>

            <div class="hidden items-center gap-3 border-l border-slate-200 pl-3 sm:flex">
                <div class="text-right">
                    <p class="text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-500">Super administrador</p>
                </div>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-800">
                    {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                </span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-md px-3 py-2 text-sm font-semibold text-slate-600 transition-colors hover:bg-slate-50 hover:text-slate-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">
                    Sair
                </button>
            </form>
        </div>
    </div>
</header>
