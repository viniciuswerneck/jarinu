<x-public-layout>
    <x-slot:title>{{ $business->name }}</x-slot:title>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14">
            <nav aria-label="Breadcrumb" class="text-sm text-slate-500">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="{{ route('home') }}" class="hover:text-brand-700">Início</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('guide.index') }}" class="hover:text-brand-700">Guia</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="font-medium text-slate-700">{{ $business->name }}</li>
                </ol>
            </nav>

            <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    @if ($business->category)
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">{{ $business->category->name }}</p>
                    @endif
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">{{ $business->name }}</h1>
                    <p class="mt-3 text-sm text-slate-600">
                        {{ collect([$business->neighborhood, $business->city, $business->state])->filter()->implode(', ') }}
                    </p>
                </div>
                @unless ($business->is_claimed)
                    <div class="inline-flex items-center gap-2 self-start rounded-full bg-amber-50 px-4 py-2 text-sm font-medium text-amber-800 ring-1 ring-inset ring-amber-200">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
                        Não reivindicado
                    </div>
                @endunless
            </div>
        </div>
    </section>

    <section class="py-12 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-8 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif
        </div>
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div class="space-y-8 lg:col-span-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-lg font-semibold text-slate-900">Sobre</h2>
                    @if ($business->description)
                        <p class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $business->description }}</p>
                    @else
                        <p class="mt-4 text-sm leading-7 text-slate-500">Este perfil ainda não possui uma descrição.</p>
                    @endif
                </div>

                @if ($business->address || $business->opening_hours)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                        <h2 class="text-lg font-semibold text-slate-900">Informações</h2>
                        <dl class="mt-4 space-y-4 text-sm">
                            @if ($business->address)
                                <div>
                                    <dt class="font-medium text-slate-900">Endereço</dt>
                                    <dd class="mt-1 text-slate-600">{{ collect([$business->address, $business->neighborhood, $business->city, $business->state])->filter()->implode(', ') }}</dd>
                                </div>
                            @endif
                            @if ($business->opening_hours)
                                <div>
                                    <dt class="font-medium text-slate-900">Horário de funcionamento</dt>
                                    <dd class="mt-1 whitespace-pre-line text-slate-600">{{ $business->opening_hours }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                @endif

                @if ($business->posts->isNotEmpty())
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                        <h2 class="text-lg font-semibold text-slate-900">Publicações</h2>
                        <div class="mt-6 space-y-6">
                            @foreach ($business->posts as $post)
                                <article class="{{ ! $loop->last ? 'border-b border-slate-100 pb-6' : '' }}">
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-1 font-medium text-brand-700 ring-1 ring-inset ring-brand-100">{{ $post->type->label() }}</span>
                                        @if ($post->published_at)
                                            <time datetime="{{ $post->published_at->toISOString() }}" class="text-slate-500">{{ $post->published_at->format('d/m/Y') }}</time>
                                        @endif
                                    </div>
                                    <h3 class="mt-3 text-base font-semibold text-slate-900">{{ $post->title }}</h3>
                                    <p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $post->body }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-slate-900">Contato</h2>
                    <ul class="mt-4 space-y-3 text-sm">
                        @if ($business->phone)
                            <li>
                                <span class="block text-slate-500">Telefone</span>
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $business->phone) }}" class="font-medium text-brand-700 hover:text-brand-800">{{ $business->phone }}</a>
                            </li>
                        @endif
                        @if ($business->whatsapp)
                            @php($whatsappDigits = preg_replace('/\D/', '', $business->whatsapp))
                            <li>
                                <span class="block text-slate-500">WhatsApp</span>
                                <a href="https://wa.me/{{ $whatsappDigits }}" target="_blank" rel="noopener noreferrer" class="font-medium text-brand-700 hover:text-brand-800">{{ $business->whatsapp }}</a>
                            </li>
                        @endif
                        @if ($business->email)
                            <li>
                                <span class="block text-slate-500">E-mail</span>
                                <a href="mailto:{{ $business->email }}" class="font-medium text-brand-700 hover:text-brand-800 break-all">{{ $business->email }}</a>
                            </li>
                        @endif
                        @if ($business->website && \Illuminate\Support\Str::startsWith($business->website, ['http://', 'https://']))
                            <li>
                                <span class="block text-slate-500">Site</span>
                                <a href="{{ $business->website }}" target="_blank" rel="noopener noreferrer" class="font-medium text-brand-700 hover:text-brand-800 break-all">{{ $business->website }}</a>
                            </li>
                        @endif
                        @if ($business->instagram && \Illuminate\Support\Str::startsWith($business->instagram, ['http://', 'https://']))
                            <li>
                                <span class="block text-slate-500">Instagram</span>
                                <a href="{{ $business->instagram }}" target="_blank" rel="noopener noreferrer" class="font-medium text-brand-700 hover:text-brand-800 break-all">{{ $business->instagram }}</a>
                            </li>
                        @endif
                        @if ($business->facebook && \Illuminate\Support\Str::startsWith($business->facebook, ['http://', 'https://']))
                            <li>
                                <span class="block text-slate-500">Facebook</span>
                                <a href="{{ $business->facebook }}" target="_blank" rel="noopener noreferrer" class="font-medium text-brand-700 hover:text-brand-800 break-all">{{ $business->facebook }}</a>
                            </li>
                        @endif
                        @unless ($business->phone || $business->whatsapp || $business->email || $business->website || $business->instagram || $business->facebook)
                            <li class="text-slate-500">Nenhuma informação de contato disponível.</li>
                        @endunless
                    </ul>
                </div>

                @unless ($business->is_claimed)
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6">
                        <h2 class="text-sm font-semibold text-amber-900">Perfil não reivindicado</h2>
                        <p class="mt-2 text-sm leading-6 text-amber-800">Este perfil foi cadastrado automaticamente e ainda não foi reivindicado pelo responsável pela empresa.</p>
                        <div class="mt-4">
                            @auth
                                <a href="{{ route('guide.claim.create', $business) }}" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800">
                                    Reivindicar esta empresa
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800">
                                    Entrar para reivindicar
                                </a>
                            @endauth
                        </div>
                    </div>
                @endunless
            </aside>
        </div>
    </section>
</x-public-layout>
