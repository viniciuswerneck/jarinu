{{-- Perfis não reivindicados são espaço do portal: convida outras empresas a se cadastrarem. --}}
<aside aria-labelledby="register-cta-title" class="relative overflow-hidden rounded-3xl bg-brand-950 p-6 text-brand-100 shadow-lg shadow-brand-900/10 sm:p-8">
    <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-sun-400/15 blur-2xl" aria-hidden="true"></div>

    <p class="relative text-xs font-semibold uppercase tracking-[0.2em] text-sun-300">Espaço para sua empresa</p>
    <h2 id="register-cta-title" class="relative mt-2 font-display text-2xl font-semibold text-white">Sua empresa também pode estar aqui</h2>
    <p class="relative mt-3 max-w-xl leading-7 text-brand-100/85">
        Coloque seu negócio no Tem em Jarinu e seja encontrado por quem mora e por quem visita a cidade. O cadastro é <strong class="font-semibold text-white">gratuito</strong>.
    </p>

    <ul class="relative mt-5 grid gap-3 text-sm sm:grid-cols-3">
        <li class="flex items-start gap-2"><x-icon name="chat" class="mt-0.5 h-5 w-5 shrink-0 text-sun-300" />Perfil com WhatsApp, telefone, endereço e horário</li>
        <li class="flex items-start gap-2"><x-icon name="tag" class="mt-0.5 h-5 w-5 shrink-0 text-sun-300" />Novidades e promoções na sua página</li>
        <li class="flex items-start gap-2"><x-icon name="sparkles" class="mt-0.5 h-5 w-5 shrink-0 text-sun-300" />Avaliações de clientes</li>
    </ul>

    <div class="relative mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-5">
        <a href="{{ route('businesses.register.create') }}" class="press inline-flex shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-full bg-sun-400 px-5 py-3 text-sm font-semibold text-brand-950 shadow-sm hover:bg-sun-300">
            Cadastrar minha empresa grátis <x-icon name="arrow-right" class="h-4 w-4" />
        </a>
        <a href="{{ route('guide.index') }}" class="text-sm font-semibold text-brand-100/85 underline-offset-2 hover:text-white hover:underline">Já está no guia? Procure e reivindique seu perfil</a>
    </div>
</aside>
