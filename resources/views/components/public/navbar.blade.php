<nav x-data="{ open: false }" class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/90">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between gap-6">
            <div class="flex items-center gap-10">
                <a href="{{ route('home') }}" class="group inline-flex items-center gap-3" aria-label="Portal de Jarinu, página inicial">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-800 text-sm font-bold tracking-tight text-white shadow-sm shadow-brand-900/20">
                        PJ
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="text-[0.7rem] font-semibold uppercase tracking-[0.24em] text-brand-700">Portal</span>
                        <span class="text-lg font-bold tracking-tight text-slate-900 group-hover:text-brand-800">Jarinu</span>
                    </span>
                </a>

                <div class="hidden items-center gap-1 md:flex">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-brand-800 bg-brand-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }} rounded-md px-3 py-2 text-sm font-semibold transition-colors">Início</a>
                    <a href="{{ route('guide.index') }}" class="{{ request()->routeIs('guide.*') ? 'text-brand-800 bg-brand-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }} rounded-md px-3 py-2 text-sm font-semibold transition-colors">Guia</a>
                    <a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.*') ? 'text-brand-800 bg-brand-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }} rounded-md px-3 py-2 text-sm font-semibold transition-colors">Agenda</a>
                    <a href="{{ route('classifieds.index') }}" class="{{ request()->routeIs('classifieds.*') ? 'text-brand-800 bg-brand-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }} rounded-md px-3 py-2 text-sm font-semibold transition-colors">Classificados</a>
                    <a href="{{ route('history.index') }}" class="{{ request()->routeIs('history.*') ? 'text-brand-800 bg-brand-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }} rounded-md px-3 py-2 text-sm font-semibold transition-colors">História</a>
                </div>
            </div>

            <div class="hidden items-center gap-3 md:flex">
                @auth
                    <span class="max-w-32 truncate text-sm font-medium text-slate-600">{{ Auth::user()->name }}</span>
                    @if (Route::has('dashboard'))
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-brand-800 bg-brand-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }} rounded-md px-3 py-2 text-sm font-semibold transition-colors">Meu painel</a>
                    @endif
                    @if (Route::has('admin.dashboard') && Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'text-brand-800 bg-brand-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }} rounded-md px-3 py-2 text-sm font-semibold transition-colors">Administração</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-md px-3 py-2 text-sm font-semibold text-slate-600 transition-colors hover:bg-slate-50 hover:text-slate-900">Sair</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 hover:text-slate-900">Entrar</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-flex items-center rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">Cadastrar</a>
                    @endif
                @endauth
            </div>

            <div class="flex md:hidden">
                <button @click="open = ! open" type="button" class="inline-flex items-center justify-center rounded-md p-2.5 text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700" aria-controls="menu-mobile" :aria-expanded="open.toString()">
                    <span class="sr-only">Abrir menu principal</span>
                    <svg x-show="!open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" x-cloak x-transition.origin.top id="menu-mobile" class="border-t border-slate-200 bg-white md:hidden">
        <div class="space-y-1 px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'bg-brand-50 text-brand-800' : 'text-slate-700 hover:bg-slate-50' }} block rounded-md px-3 py-2 text-base font-semibold">Início</a>
            <a href="{{ route('guide.index') }}" class="{{ request()->routeIs('guide.*') ? 'bg-brand-50 text-brand-800' : 'text-slate-700 hover:bg-slate-50' }} block rounded-md px-3 py-2 text-base font-semibold">Guia</a>
            <a href="{{ route('events.index') }}" class="block rounded-md px-3 py-2 text-base font-semibold text-slate-700 hover:bg-slate-50">Agenda</a>
            <a href="{{ route('classifieds.index') }}" class="block rounded-md px-3 py-2 text-base font-semibold text-slate-700 hover:bg-slate-50">Classificados</a>
            <a href="{{ route('history.index') }}" class="block rounded-md px-3 py-2 text-base font-semibold text-slate-700 hover:bg-slate-50">História</a>
        </div>
        <div class="border-t border-slate-200 px-4 py-4 sm:px-6">
            @auth
                <div class="px-3 pb-3">
                    <p class="text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                    <p class="text-sm text-slate-500">{{ Auth::user()->email }}</p>
                </div>
                @if (Route::has('dashboard'))
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-brand-50 text-brand-800' : 'text-slate-700 hover:bg-slate-50' }} block rounded-md px-3 py-2 text-base font-semibold">Meu painel</a>
                @endif
                @if (Route::has('admin.dashboard') && Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'bg-brand-50 text-brand-800' : 'text-slate-700 hover:bg-slate-50' }} block rounded-md px-3 py-2 text-base font-semibold">Administração</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full rounded-md px-3 py-2 text-left text-base font-semibold text-slate-700 hover:bg-slate-50">Sair</button>
                </form>
            @else
                <div class="flex flex-col gap-2">
                    <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-base font-semibold text-slate-700 hover:bg-slate-50">Entrar</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-lg bg-brand-800 px-4 py-2.5 text-base font-semibold text-white shadow-sm transition-colors hover:bg-brand-700">Cadastrar</a>
                    @endif
                </div>
            @endauth
        </div>
    </div>
</nav>
