<x-public-layout>
    {{-- Hero --}}
    <section class="relative overflow-hidden border-b border-slate-200 bg-white">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(79,133,129,0.12),_transparent_45%),radial-gradient(circle_at_bottom_left,_rgba(15,23,42,0.04),_transparent_40%)]"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 sm:py-24 lg:px-8 lg:py-28">
            <div class="max-w-3xl">
                <p class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-brand-800">
                    O portal oficial da comunidade
                </p>
                <h1 class="mt-6 text-4xl font-bold tracking-tight text-slate-950 sm:text-5xl lg:text-6xl">
                    Tudo o que você precisa de Jarinu, em um só lugar.
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                    Encontre comércios e serviços, acompanhe a agenda da cidade, descubra classificados e conheça a história de Jarinu com a confiança de um portal feito para a comunidade.
                </p>

                <form action="{{ route('guide.index') }}" method="GET" role="search" class="mt-10 max-w-2xl">
                    <label for="busca-portal" class="sr-only">O que você procura em Jarinu?</label>
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative flex-1">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                            </div>
                            <input id="busca-portal" name="q" type="search" placeholder="O que você procura em Jarinu?" class="block w-full rounded-xl border-slate-300 bg-white py-3.5 pl-11 pr-4 text-base text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-brand-500 focus:ring-brand-500" />
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-brand-800 px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">
                            Buscar
                        </button>
                    </div>
                    <p class="mt-3 text-sm text-slate-500">Ex.: farmácia, mercado, eletricista, eventos do fim de semana.</p>
                </form>
            </div>

            <dl class="mt-14 grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white/80 p-5 shadow-sm">
                    <dt class="text-sm font-medium text-slate-500">Comércios e serviços</dt>
                    <dd class="mt-2 text-base font-semibold text-slate-900">Encontre empresas locais com facilidade</dd>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white/80 p-5 shadow-sm">
                    <dt class="text-sm font-medium text-slate-500">Agenda da cidade</dt>
                    <dd class="mt-2 text-base font-semibold text-slate-900">Acompanhe eventos e programação</dd>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white/80 p-5 shadow-sm">
                    <dt class="text-sm font-medium text-slate-500">Classificados locais</dt>
                    <dd class="mt-2 text-base font-semibold text-slate-900">Compre e venda com contato direto</dd>
                </div>
            </dl>
        </div>
    </section>

    {{-- Guia --}}
    <section id="guia" class="py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Guia</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Comércios e serviços de Jarinu</h2>
                    <p class="mt-4 text-base leading-7 text-slate-600">Um guia prático para encontrar empresas, profissionais e serviços perto de você.</p>
                </div>
                <a href="{{ route('guide.index') }}" class="inline-flex items-center text-sm font-semibold text-brand-700 hover:text-brand-800">
                    Ver guia completo
                    <svg class="ml-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-3">
                <a href="{{ route('guide.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-brand-200 hover:shadow-md">
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" /></svg>
                    </div>
                    <h3 class="mt-5 text-lg font-semibold text-slate-900 group-hover:text-brand-800">Comércio local</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Mercados, farmácias, lojas e estabelecimentos essenciais da cidade.</p>
                    <p class="mt-4 text-sm font-medium text-brand-700">Explorar guia</p>
                </a>
                <a href="{{ route('guide.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-brand-200 hover:shadow-md">
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.049.58.025 1.194-.14 1.743" /></svg>
                    </div>
                    <h3 class="mt-5 text-lg font-semibold text-slate-900 group-hover:text-brand-800">Serviços</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Profissionais e prestadores de serviço para o dia a dia.</p>
                    <p class="mt-4 text-sm font-medium text-brand-700">Explorar guia</p>
                </a>
                <a href="{{ route('guide.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-brand-200 hover:shadow-md">
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                    </div>
                    <h3 class="mt-5 text-lg font-semibold text-slate-900 group-hover:text-brand-800">Endereços e contato</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Informações úteis para você chegar rápido e falar com a empresa.</p>
                    <p class="mt-4 text-sm font-medium text-brand-700">Explorar guia</p>
                </a>
            </div>
        </div>
    </section>

    {{-- Agenda --}}
    <section id="agenda" class="border-y border-slate-200 bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Agenda</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Próximos eventos em Jarinu</h2>
                    <p class="mt-4 text-base leading-7 text-slate-600">Festas, programação cultural, esportiva e comunitária em um calendário fácil de acompanhar.</p>
                </div>
                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-600">Atualizações em breve</span>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-3">
                <article class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-700">Evento comunitário</p>
                    <h3 class="mt-3 text-lg font-semibold text-slate-900">Programação local em destaque</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Os próximos eventos da cidade aparecerão aqui com data, local e detalhes.</p>
                    <div class="mt-6 flex items-center gap-2 text-sm text-slate-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                        <span>Data a definir</span>
                    </div>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-700">Cultura e lazer</p>
                    <h3 class="mt-3 text-lg font-semibold text-slate-900">Atrações para toda a família</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Um espaço dedicado ao que acontece em Jarinu para você se programar.</p>
                    <div class="mt-6 flex items-center gap-2 text-sm text-slate-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                        <span>Jarinu, SP</span>
                    </div>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-700">Agenda oficial</p>
                    <h3 class="mt-3 text-lg font-semibold text-slate-900">Informação clara e confiável</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Divulgação organizada para moradores e visitantes encontrarem tudo com facilidade.</p>
                    <div class="mt-6 flex items-center gap-2 text-sm text-slate-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        <span>Horários em breve</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- Classificados --}}
    <section id="classificados" class="py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Classificados</p>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Classificados da comunidade</h2>
                <p class="mt-4 text-base leading-7 text-slate-600">Anúncios de moradores para comprar e vender com contato direto, no estilo simples e útil de um classificado local.</p>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-3">
                <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Categoria</span>
                        <span class="text-sm font-semibold text-slate-900">A combinar</span>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900">Seu anúncio pode aparecer aqui</h3>
                    <p class="mt-2 flex-1 text-sm leading-6 text-slate-600">Publique itens para venda e converse diretamente com interessados.</p>
                    <p class="mt-6 text-sm font-medium text-slate-500">Em breve</p>
                </article>
                <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Categoria</span>
                        <span class="text-sm font-semibold text-slate-900">A combinar</span>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900">Negócios locais com simplicidade</h3>
                    <p class="mt-2 flex-1 text-sm leading-6 text-slate-600">Classificados organizados para facilitar a vida de quem mora em Jarinu.</p>
                    <p class="mt-6 text-sm font-medium text-slate-500">Em breve</p>
                </article>
                <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Categoria</span>
                        <span class="text-sm font-semibold text-slate-900">A combinar</span>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900">Contato direto, sem complicação</h3>
                    <p class="mt-2 flex-1 text-sm leading-6 text-slate-600">Os interessados entram em contato por WhatsApp, telefone ou outros meios informados.</p>
                    <p class="mt-6 text-sm font-medium text-slate-500">Em breve</p>
                </article>
            </div>
        </div>
    </section>

    {{-- História --}}
    <section id="historia" class="border-t border-slate-200 bg-brand-950 py-20 text-white sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-200">História</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">Conheça a história de Jarinu</h2>
                    <p class="mt-5 max-w-2xl text-base leading-7 text-brand-100/90">
                        Além de ser útil no dia a dia, o Portal de Jarinu também valoriza a memória da cidade — sua origem, seus marcos e as histórias que fazem parte da comunidade.
                    </p>
                </div>
                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                        <h3 class="text-lg font-semibold text-white">Conteúdo institucional em construção</h3>
                        <p class="mt-3 text-sm leading-6 text-brand-100/80">
                            Em breve você encontrará páginas sobre a origem de Jarinu, marcos históricos, pontos culturais e registros que contam a trajetória da cidade.
                        </p>
                        <a href="{{ route('history.index') }}" class="mt-6 inline-flex items-center text-sm font-semibold text-white transition hover:text-brand-100">
                            Acompanhar novidades
                            <svg class="ml-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
