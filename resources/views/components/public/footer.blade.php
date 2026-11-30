<footer class="mt-auto">
    <x-public.hills tone="dark" class="h-16 sm:h-24 -mb-px" />
    <div class="bg-brand-950 text-brand-100">
        <div class="mx-auto max-w-7xl px-4 pb-10 pt-8 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-8">
                <div class="lg:col-span-5">
                    <a href="{{ route('home') }}" aria-label="Tem em Jarinu, página inicial">
                        <x-logo dark />
                    </a>
                    <p class="mt-5 max-w-md text-sm leading-6 text-brand-100/80">
                        Comércios, serviços, eventos, classificados e a história de Jarinu em um só lugar. Feito para quem vive e visita a cidade.
                    </p>
                    @if ($socialLinks = \App\Models\Setting::socialLinks())
                        <ul class="mt-5 flex flex-wrap gap-2 text-sm">
                            @foreach ($socialLinks as $label => $url)
                                <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-full bg-white/10 px-3 py-1.5 font-semibold text-white transition hover:bg-white/20">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-8 sm:grid-cols-3 lg:col-span-7">
                    <div>
                        <h3 class="text-sm font-semibold text-sun-300">Explore</h3>
                        <ul class="mt-4 space-y-3 text-sm">
                            <li><a href="{{ route('guide.index') }}" class="transition hover:text-white">Guia</a></li>
                            <li><a href="{{ route('events.index') }}" class="transition hover:text-white">Agenda</a></li>
                            <li><a href="{{ route('classifieds.index') }}" class="transition hover:text-white">Classificados</a></li>
                            <li><a href="{{ route('history.index') }}" class="transition hover:text-white">História</a></li>
                            <li><a href="{{ route('tourism.index') }}" class="transition hover:text-white">Turismo</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-sun-300">Conta</h3>
                        <ul class="mt-4 space-y-3 text-sm">
                            @auth
                                <li><a href="{{ route('dashboard') }}" class="transition hover:text-white">Meu painel</a></li>
                                @if (Auth::user()->isAdmin())
                                    <li><a href="{{ route('admin.dashboard') }}" class="transition hover:text-white">Administração</a></li>
                                @endif
                                <li><a href="{{ route('profile.edit') }}" class="transition hover:text-white">Meu perfil</a></li>
                            @else
                                <li><a href="{{ route('login') }}" class="transition hover:text-white">Entrar</a></li>
                                @if (Route::has('register'))
                                    <li><a href="{{ route('register') }}" class="transition hover:text-white">Cadastrar</a></li>
                                @endif
                            @endauth
                            <li><a href="{{ route('dashboard.classifieds.create') }}" class="transition hover:text-white">Anunciar grátis</a></li>
                            <li><a href="{{ route('businesses.register.create') }}" class="transition hover:text-white">Cadastrar empresa grátis</a></li>
                        </ul>
                    </div>
                    @php($institutionalPages = \App\Models\Page::query()->published()->section(\App\Models\Page::SECTION_INSTITUTIONAL)->get(['id', 'section', 'title', 'slug']))
                    <div>
                        <h3 class="text-sm font-semibold text-sun-300">Tem em Jarinu</h3>
                        <ul class="mt-4 space-y-3 text-sm">
                            @foreach ($institutionalPages as $institutionalPage)
                                <li><a href="{{ $institutionalPage->url() }}" class="transition hover:text-white">{{ $institutionalPage->title }}</a></li>
                            @endforeach
                            <li><a href="{{ route('contact.create') }}" class="transition hover:text-white">Fale com a gente</a></li>
                            <li><x-public.install-app /></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-12 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-brand-100/70 sm:flex-row sm:items-center sm:justify-between">
                <p>
                    &copy; {{ date('Y') }} Tem em Jarinu. Desenvolvido por
                    <a href="https://lab.werneck.dev.br/" target="_blank" rel="noopener" class="font-semibold text-sun-300 underline-offset-2 hover:text-sun-200 hover:underline">WerneckLab</a>.
                    @if (\App\Models\Setting::analyticsId())
                        · <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-cookie-consent'))" class="underline underline-offset-2 hover:text-white">Preferências de cookies</button>
                    @endif
                </p>
                <p>
                    Dados públicos do guia: <a href="https://overturemaps.org" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">Overture Maps Foundation</a> (CDLA-Permissive-2.0) e <a href="https://www.jarinu.sp.gov.br/turismo" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">Prefeitura de Jarinu</a>.
                </p>
            </div>
        </div>
    </div>
</footer>
