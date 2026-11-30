<x-public-layout>
    <x-slot:title>{{ $classified->title }} · Classificados</x-slot:title>

    <section class="py-10 sm:py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <nav class="text-sm text-slate-500" aria-label="Navegação estrutural">
                <a href="{{ route('classifieds.index') }}" class="font-medium text-brand-700 hover:text-brand-800">Classificados</a>
                @if ($classified->category)
                    <span aria-hidden="true"> / </span>
                    <a href="{{ route('classifieds.index', ['categoria' => $classified->category->slug]) }}" class="hover:text-slate-700">{{ $classified->category->name }}</a>
                @endif
            </nav>

            @if ($isPreview)
                <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    <strong>Pré-visualização.</strong> Este anúncio não está visível ao público (status: {{ $classified->isExpired() ? 'Expirado' : $classified->status->label() }}).
                </div>
            @endif

            <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_360px]">
                <div class="space-y-6">
                    @if ($classified->images->isNotEmpty())
                        <div x-data="{ active: 0 }" class="space-y-3">
                            <div class="aspect-[4/3] overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                                @foreach ($classified->images as $index => $image)
                                    <img x-show="active === {{ $index }}" @if ($index > 0) x-cloak @endif src="{{ $image->url() }}" alt="Foto {{ $index + 1 }} de {{ $classified->title }}" class="h-full w-full object-contain">
                                @endforeach
                            </div>
                            @if ($classified->images->count() > 1)
                                <div class="flex gap-3 overflow-x-auto">
                                    @foreach ($classified->images as $index => $image)
                                        <button type="button" @click="active = {{ $index }}" :class="active === {{ $index }} ? 'ring-2 ring-brand-600' : 'ring-1 ring-slate-200'" class="h-20 w-24 shrink-0 overflow-hidden rounded-lg bg-slate-100" aria-label="Ver foto {{ $index + 1 }}">
                                            <img src="{{ $image->url() }}" alt="" class="h-full w-full object-cover">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                        <h2 class="text-base font-semibold text-slate-900">Descrição</h2>
                        <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-700">{{ $classified->description }}</p>
                    </div>
                </div>

                <aside class="space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h1 class="text-2xl font-bold tracking-tight text-slate-950">{{ $classified->title }}</h1>
                        <p class="mt-3 text-3xl font-bold text-brand-800">{{ $classified->formattedPrice() }}</p>
                        <dl class="mt-5 space-y-2 text-sm text-slate-600">
                            <div class="flex justify-between gap-4">
                                <dt>Local</dt>
                                <dd class="text-right font-medium text-slate-800">{{ collect([$classified->neighborhood, $classified->city])->filter()->implode(', ') }}</dd>
                            </div>
                            @if ($classified->published_at)
                                <div class="flex justify-between gap-4">
                                    <dt>Publicado</dt>
                                    <dd class="text-right font-medium text-slate-800">{{ $classified->published_at->format('d/m/Y') }}</dd>
                                </div>
                            @endif
                            <div class="flex justify-between gap-4">
                                <dt>Anunciante</dt>
                                <dd class="text-right font-medium text-slate-800">{{ \Illuminate\Support\Str::of($classified->user->name)->explode(' ')->first() }}</dd>
                            </div>
                        </dl>

                        <div class="mt-6 space-y-3">
                            @if ($classified->whatsappUrl())
                                <a href="{{ $classified->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="flex w-full items-center justify-center rounded-lg bg-green-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700">
                                    Conversar no WhatsApp
                                </a>
                            @endif
                            @if ($classified->phone)
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $classified->phone) }}" class="flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-800 transition hover:bg-slate-50">
                                    Ligar: {{ $classified->phone }}
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="rounded-2xl border border-sky-200 bg-sky-50 p-6 text-sm leading-6 text-sky-900">
                        <h2 class="font-semibold">Dicas de segurança</h2>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            <li>Combine a entrega em local público e movimentado.</li>
                            <li>Confira o produto antes de pagar.</li>
                            <li>Desconfie de preços muito abaixo do mercado e nunca pague adiantado para desconhecidos.</li>
                        </ul>
                        <p class="mt-3 text-xs text-sky-800">O Portal de Jarinu não intermedeia as negociações.</p>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-public-layout>
