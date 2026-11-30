<footer class="border-t border-slate-200 bg-white">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-12 lg:gap-8">
            <div class="lg:col-span-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-800 text-sm font-bold tracking-tight text-white">PJ</span>
                    <span class="flex flex-col leading-none">
                        <span class="text-[0.7rem] font-semibold uppercase tracking-[0.24em] text-brand-700">Portal</span>
                        <span class="text-lg font-bold tracking-tight text-slate-900">Jarinu</span>
                    </span>
                </a>
                <p class="mt-4 max-w-md text-sm leading-6 text-slate-600">
                    Um portal confiável para encontrar comércios, serviços, eventos, classificados e a história de Jarinu em um só lugar.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-8 sm:grid-cols-3 lg:col-span-7">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Navegação</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600">
                        <li><a href="{{ route('guide.index') }}" class="transition hover:text-brand-800">Guia</a></li>
                        <li><a href="{{ route('events.index') }}" class="transition hover:text-brand-800">Agenda</a></li>
                        <li><a href="{{ route('classifieds.index') }}" class="transition hover:text-brand-800">Classificados</a></li>
                        <li><a href="{{ route('history.index') }}" class="transition hover:text-brand-800">História</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Conta</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600">
                        @auth
                            @if (Route::has('admin.dashboard') && Auth::user()->isAdmin())
                                <li><a href="{{ route('admin.dashboard') }}" class="transition hover:text-brand-800">Administração</a></li>
                            @endif
                            <li><a href="{{ route('profile.edit') }}" class="transition hover:text-brand-800">Meu perfil</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="transition hover:text-brand-800">Entrar</a></li>
                            @if (Route::has('register'))
                                <li><a href="{{ route('register') }}" class="transition hover:text-brand-800">Cadastrar</a></li>
                            @endif
                        @endauth
                    </ul>
                </div>
                @php($institutionalPages = \App\Models\Page::query()->published()->section(\App\Models\Page::SECTION_INSTITUTIONAL)->get(['id', 'section', 'title', 'slug']))
                @if ($institutionalPages->isNotEmpty())
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Portal</h3>
                        <ul class="mt-4 space-y-3 text-sm text-slate-600">
                            @foreach ($institutionalPages as $institutionalPage)
                                <li><a href="{{ $institutionalPage->url() }}" class="transition hover:text-brand-800">{{ $institutionalPage->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-12 border-t border-slate-200 pt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-500">&copy; {{ date('Y') }} Portal de Jarinu. Todos os direitos reservados.</p>
            <p class="text-sm text-slate-500">
                Dados do guia em parte &copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer" class="font-medium text-slate-600 underline hover:text-slate-900">colaboradores do OpenStreetMap</a> (ODbL).
            </p>
        </div>
    </div>
</footer>
