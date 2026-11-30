<x-public-layout>
    <x-slot:title>{{ $classified->title }} · Classificados</x-slot:title>
    <x-slot:description>{{ $classified->formattedPrice() }} · {{ $classified->description }}</x-slot:description>

    @php($style = $classified->category?->style() ?? \App\Support\CategoryStyle::for(null))

    <section class="bg-gradient-to-b from-sun-50 to-cream py-8 sm:py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <nav class="flex min-w-0 items-center gap-2 text-sm text-slate-500" aria-label="Navegação estrutural">
                <a href="{{ route('classifieds.index') }}" class="shrink-0 font-semibold text-brand-700 hover:text-brand-800">Classificados</a>
                @if ($classified->category)
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('classifieds.index', ['categoria' => $classified->category->slug]) }}" class="min-w-0 truncate hover:text-slate-700">{{ $classified->category->name }}</a>
                @endif
            </nav>

            @if ($isPreview)
                <div class="mt-6 rounded-2xl bg-sun-100 px-5 py-4 text-sm text-sun-900 ring-1 ring-sun-200">
                    <strong>Pré-visualização.</strong> Este anúncio não está visível ao público (status: {{ $classified->isExpired() ? 'Expirado' : $classified->status->label() }}).
                </div>
            @endif

            <div class="mt-6 grid grid-cols-1 gap-8 lg:grid-cols-[minmax(0,1fr)_380px]">
                <div class="min-w-0 space-y-6">
                    @if ($classified->images->isNotEmpty())
                        <div x-data="{ active: 0 }" class="space-y-3">
                            <div class="relative aspect-[4/3] overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-black/5">
                                @foreach ($classified->images as $index => $image)
                                    <img x-show="active === {{ $index }}" x-transition.opacity.duration.150ms @if ($index > 0) x-cloak @endif src="{{ $image->url() }}" alt="Foto {{ $index + 1 }} de {{ $classified->title }}" class="absolute inset-0 h-full w-full object-contain">
                                @endforeach
                            </div>
                            @if ($classified->images->count() > 1)
                                <div class="flex gap-3 overflow-x-auto pb-1">
                                    @foreach ($classified->images as $index => $image)
                                        <button type="button" @click="active = {{ $index }}" :class="active === {{ $index }} ? 'ring-2 ring-brand-600 ring-offset-2 ring-offset-cream' : 'ring-1 ring-black/10 opacity-80'" class="h-20 w-24 shrink-0 overflow-hidden rounded-xl bg-white" aria-label="Ver foto {{ $index + 1 }}">
                                            <img src="{{ $image->url() }}" alt="" class="h-full w-full object-cover">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="flex aspect-[16/9] items-center justify-center rounded-3xl {{ $style['soft'] }} {{ $style['text'] }}">
                            <x-icon :name="$style['icon']" class="h-20 w-20 opacity-50" />
                        </div>
                    @endif

                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5 sm:p-8">
                        <h2 class="text-2xl font-semibold text-brand-950">Descrição</h2>
                        <p class="mt-4 whitespace-pre-line leading-8 text-slate-700 [overflow-wrap:anywhere]">{{ $classified->description }}</p>
                    </div>
                </div>

                <aside class="min-w-0 space-y-6">
                    <div class="rounded-3xl bg-white p-6 shadow-lg shadow-brand-900/5 ring-1 ring-black/5 lg:sticky lg:top-36">
                        @if ($classified->category)
                            <span class="inline-flex items-center gap-1.5 rounded-full {{ $style['soft'] }} px-3 py-1 text-xs font-semibold {{ $style['text'] }}"><x-icon :name="$style['icon']" class="h-3.5 w-3.5" />{{ $classified->category->name }}</span>
                        @endif
                        <h1 class="mt-3 text-3xl font-semibold leading-tight text-brand-950 [overflow-wrap:anywhere]">{{ $classified->title }}</h1>
                        <p class="mt-4 font-display text-4xl font-semibold text-brand-700">{{ $classified->formattedPrice() }}</p>

                        <dl class="mt-6 space-y-3 border-t border-slate-100 pt-5 text-sm">
                            <div class="flex items-start justify-between gap-4">
                                <dt class="flex shrink-0 items-center gap-2 text-slate-500"><x-icon name="map-pin" class="h-4 w-4" />Local</dt>
                                <dd class="text-right font-medium text-slate-800">{{ collect([$classified->neighborhood, $classified->city])->filter()->implode(', ') }}</dd>
                            </div>
                            @if ($classified->published_at)
                                <div class="flex items-start justify-between gap-4">
                                    <dt class="flex shrink-0 items-center gap-2 text-slate-500"><x-icon name="calendar" class="h-4 w-4" />Publicado</dt>
                                    <dd class="text-right font-medium text-slate-800">{{ $classified->published_at->format('d/m/Y') }}</dd>
                                </div>
                            @endif
                            <div class="flex items-start justify-between gap-4">
                                <dt class="flex shrink-0 items-center gap-2 text-slate-500"><x-icon name="users" class="h-4 w-4" />Anunciante</dt>
                                <dd class="min-w-0 truncate text-right font-medium text-slate-800">{{ \Illuminate\Support\Str::of($classified->user->name)->explode(' ')->first() }}</dd>
                            </div>
                        </dl>

                        <div class="mt-6 space-y-3">
                            @if ($classified->whatsappUrl())
                                <a href="{{ $classified->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="press flex w-full items-center justify-center gap-2 rounded-full bg-[#1fa855] px-5 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-[#178f47]">
                                    <x-icon name="chat" class="h-5 w-5" /> Conversar no WhatsApp
                                </a>
                            @endif
                            @if ($classified->phone)
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $classified->phone) }}" class="press flex w-full items-center justify-center gap-2 rounded-full bg-cream px-5 py-3.5 text-sm font-semibold text-brand-900 ring-1 ring-brand-100 hover:bg-brand-50">
                                    <x-icon name="phone" class="h-5 w-5" /> Ligar: {{ $classified->phone }}
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="rounded-3xl bg-sky-50 p-6 text-sm leading-6 text-sky-900 ring-1 ring-sky-100">
                        <h2 class="flex items-center gap-2 font-display text-lg font-semibold"><x-icon name="heart" class="h-5 w-5" />Negocie com segurança</h2>
                        <ul class="mt-3 list-disc space-y-1 pl-5">
                            <li>Combine a entrega em local público e movimentado.</li>
                            <li>Confira o produto antes de pagar.</li>
                            <li>Desconfie de preços muito abaixo do mercado e nunca pague adiantado para desconhecidos.</li>
                        </ul>
                        <p class="mt-3 text-xs text-sky-800">O Tem em Jarinu não intermedeia as negociações.</p>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-public-layout>
