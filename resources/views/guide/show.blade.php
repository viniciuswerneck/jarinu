<x-public-layout>
    <x-slot:title>{{ $business->name }}</x-slot:title>
    <x-slot:description>{{ $business->name }} em Jarinu{{ $business->category ? ' · '.$business->category->name : '' }}. {{ $business->description ?: 'Endereço, telefone, horários e avaliações no Tem em Jarinu.' }}</x-slot:description>

    @php
        $style = $business->category?->style() ?? \App\Support\CategoryStyle::for(null);
        $website = \App\Models\Business::safeUrl($business->website);
        $instagram = \App\Models\Business::safeUrl($business->instagram);
        $facebook = \App\Models\Business::safeUrl($business->facebook);
        $hasContact = $business->phone || $business->whatsappUrl() || $business->email || $website || $instagram || $facebook;
        $openingStatus = $business->openingStatus();
        $structuredHours = is_array($business->opening_hours_structured) ? ($business->opening_hours_structured['days'] ?? null) : null;
        $hasStructuredHours = $openingStatus['state'] !== 'unknown';
        $mapsUrl = $business->mapsDirectionsUrl();
        $shareUrl = $business->shareUrl();
        $logoUrl = $business->logoUrl();
        $dayLabels = ['mon' => 'Segunda', 'tue' => 'Terça', 'wed' => 'Quarta', 'thu' => 'Quinta', 'fri' => 'Sexta', 'sat' => 'Sábado', 'sun' => 'Domingo'];
        $todayKey = ['Mon' => 'mon', 'Tue' => 'tue', 'Wed' => 'wed', 'Thu' => 'thu', 'Fri' => 'fri', 'Sat' => 'sat', 'Sun' => 'sun'][now()->format('D')] ?? null;
        $hasCoords = $business->latitude !== null && $business->longitude !== null;
        $addressQuery = collect([$business->address, $business->neighborhood, $business->city, $business->state, 'Brasil'])->filter(fn ($v) => filled($v))->implode(', ');
        $hasMap = $hasCoords || $addressQuery !== '';
        $wazeUrl = $hasCoords
            ? 'https://waze.com/ul?ll='.$business->latitude.','.$business->longitude.'&navigate=yes'
            : ($addressQuery !== '' ? 'https://waze.com/ul?q='.rawurlencode($addressQuery).'&navigate=yes' : null);
        $reviewCount = (int) $business->approved_reviews_count;
        $averageRating = (float) ($business->approved_reviews_avg_rating ?? 0);
        $ogImage = $business->images->first()?->url() ?? $logoUrl;

        $schemaAddress = array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $business->address,
            'addressLocality' => $business->city ?: 'Jarinu',
            'addressRegion' => $business->state ?: 'SP',
            'addressCountry' => 'BR',
        ], fn ($v) => $v !== null && $v !== '');

        $schemaSameAs = collect([$website, $instagram, $facebook])->filter()->values()->all();

        $daySchemaMap = ['mon' => 'Monday', 'tue' => 'Tuesday', 'wed' => 'Wednesday', 'thu' => 'Thursday', 'fri' => 'Friday', 'sat' => 'Saturday', 'sun' => 'Sunday'];
        $openingHoursSpecification = [];
        if ($hasStructuredHours && is_array($structuredHours)) {
            foreach ($daySchemaMap as $key => $schemaDay) {
                foreach (is_array($structuredHours[$key] ?? null) ? $structuredHours[$key] : [] as $interval) {
                    $open = $interval['open'] ?? null;
                    $close = $interval['close'] ?? null;
                    if (is_string($open) && is_string($close) && $open !== '' && $close !== '') {
                        $openingHoursSpecification[] = [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => $schemaDay,
                            'opens' => $open,
                            'closes' => $close,
                        ];
                    }
                }
            }
        }

        $localBusinessSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => $business->name,
            'description' => $business->description,
            'url' => $business->shareUrl(),
            'image' => $ogImage,
            'telephone' => $business->phone,
            'email' => $business->email,
            'address' => $schemaAddress,
            'geo' => $hasCoords ? [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) $business->latitude,
                'longitude' => (float) $business->longitude,
            ] : null,
            'openingHoursSpecification' => $openingHoursSpecification ?: null,
            'sameAs' => $schemaSameAs ?: null,
            'aggregateRating' => $reviewCount > 0 ? [
                '@type' => 'AggregateRating',
                'ratingValue' => round($averageRating, 1),
                'reviewCount' => $reviewCount,
            ] : null,
        ], fn ($v) => $v !== null && $v !== '' && $v !== []);
    @endphp

    @if ($ogImage)
        <x-slot:ogImage>{{ $ogImage }}</x-slot:ogImage>
        <x-slot:ogImageAlt>{{ $business->name }} em Jarinu</x-slot:ogImageAlt>
    @endif

    <script type="application/ld+json">@json($localBusinessSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>

    <section class="relative overflow-hidden bg-gradient-to-br {{ $style['bar'] }}">
        <div class="pointer-events-none absolute -right-10 -top-10 hidden h-48 w-48 rounded-full bg-white/20 sm:block" aria-hidden="true"></div>
        <x-fa :name="$style['icon']" class="pointer-events-none absolute right-8 top-8 hidden h-32 w-32 text-white/15 lg:block" />
        <div class="relative mx-auto max-w-7xl px-4 pb-24 pt-8 sm:px-6 sm:pb-28 lg:px-8">
            <nav aria-label="Navegação estrutural" class="text-sm text-white/80">
                <ol class="flex min-w-0 items-center gap-2">
                    <li class="shrink-0"><a href="{{ route('home') }}" class="hover:text-white">Início</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="shrink-0"><a href="{{ route('guide.index') }}" class="hover:text-white">Guia</a></li>
                    @if ($business->category)
                        <li aria-hidden="true">/</li>
                        <li class="min-w-0 truncate"><a href="{{ route('guide.index', ['categoria' => $business->category->slug]) }}" class="hover:text-white">{{ $business->category->name }}</a></li>
                    @endif
                </ol>
            </nav>

            <div class="mt-8 flex flex-col gap-6 sm:flex-row sm:items-end">
                <span class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-3xl bg-white {{ $style['text'] }} shadow-xl">
                    @if ($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $business->name }}" class="h-full w-full object-cover">
                    @else
                        <x-fa :name="$style['icon']" class="h-10 w-10" />
                    @endif
                </span>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($business->category)
                            <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold uppercase tracking-[0.14em] text-white">{{ $business->category->name }}</span>
                        @endif
                        @if ($business->is_claimed)
                            <span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-brand-800">✓ Perfil verificado</span>
                        @else
                            <span class="rounded-full bg-black/15 px-3 py-1 text-xs font-semibold text-white">Não reivindicado</span>
                        @endif
                        @if ($hasStructuredHours)
                            <span @class([
                                'rounded-full px-3 py-1 text-xs font-bold',
                                'bg-emerald-100 text-emerald-800' => $openingStatus['is_open'],
                                'bg-white/20 text-white' => ! $openingStatus['is_open'],
                            ])>{{ $openingStatus['label'] }}</span>
                        @endif
                    </div>
                    <h1 class="mt-3 text-4xl font-semibold leading-tight text-white [overflow-wrap:anywhere] sm:text-5xl">{{ $business->name }}</h1>
                    @if ($business->neighborhood || $business->city)
                        <p class="mt-3 flex items-center gap-2 text-white/90"><x-icon name="map-pin" class="h-4 w-4 shrink-0" />{{ collect([$business->neighborhood, $business->city])->filter()->implode(', ') }}</p>
                    @endif
                    @if ($reviewCount > 0)
                        <a href="#avaliacoes" class="mt-3 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-sm text-white hover:bg-white/20">
                            <x-public.stars :rating="$averageRating" size="h-4 w-4" class="[&_svg.text-slate-200]:text-white/30" />
                            <span class="font-semibold">{{ number_format($averageRating, 1, ',', '') }}</span>
                            <span class="text-white/80">({{ $reviewCount }} {{ $reviewCount === 1 ? 'avaliação' : 'avaliações' }})</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
        <x-public.hills tone="blend" class="absolute inset-x-0 bottom-0 h-14 sm:h-20" />
    </section>

    @if ($business->status !== \App\Enums\BusinessStatus::PUBLISHED)
        <div class="bg-amber-100 px-4 py-3 text-center text-sm font-semibold text-amber-900" role="status">
            Esta empresa não está publicada ({{ mb_strtolower($business->status->label()) }}). Só administradores veem esta página.
            <a href="{{ route('admin.businesses.index', ['status' => $business->status->value]) }}" class="underline">Voltar para a moderação</a>
        </div>
    @endif

    <section class="pb-16">
        @if (! $business->is_claimed && ($business->source || $business->osm_id))
            <div class="relative z-10 mx-auto max-w-7xl px-4 pb-6 sm:px-6 lg:-mt-6 lg:px-8">
                @include('guide.partials.source-notice')
            </div>
        @endif
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-white p-4 shadow-lg shadow-brand-900/5 ring-1 ring-black/5 sm:p-5">
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @if ($business->phone)
                        <a href="tel:{{ preg_replace('/[^\d+]/', '', \Illuminate\Support\Str::before($business->phone, '/')) }}" class="press inline-flex min-h-12 items-center justify-center gap-2 rounded-2xl bg-cream px-4 py-3 text-sm font-semibold text-brand-900 ring-1 ring-brand-100 hover:bg-brand-50">
                            <x-icon name="phone" class="h-5 w-5" />
                            <span>Ligar</span>
                        </a>
                    @endif
                    @if ($business->whatsappUrl())
                        <a href="{{ $business->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="press inline-flex min-h-12 items-center justify-center gap-2 rounded-2xl bg-[#1fa855] px-4 py-3 text-sm font-semibold text-white hover:bg-[#178f47]">
                            <x-icon name="chat" class="h-5 w-5" />
                            <span>WhatsApp</span>
                        </a>
                    @endif
                    @if ($mapsUrl)
                        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="press inline-flex min-h-12 items-center justify-center gap-2 rounded-2xl bg-cream px-4 py-3 text-sm font-semibold text-brand-900 ring-1 ring-brand-100 hover:bg-brand-50">
                            <x-icon name="map-pin" class="h-5 w-5" />
                            <span>Como chegar</span>
                        </a>
                    @endif
                    <button type="button" class="press inline-flex min-h-12 items-center justify-center gap-2 rounded-2xl bg-cream px-4 py-3 text-sm font-semibold text-brand-900 ring-1 ring-brand-100 hover:bg-brand-50" data-share-url="{{ $shareUrl }}" data-share-title="{{ $business->name }}" x-data="{ copied: false, async share() { const url = this.$el.dataset.shareUrl; const title = this.$el.dataset.shareTitle; if (navigator.share) { try { await navigator.share({ title, url }); return; } catch (e) { if (e.name === 'AbortError') return; } } try { await navigator.clipboard.writeText(url); this.copied = true; setTimeout(() => this.copied = false, 2000); return; } catch (e) {} const input = document.createElement('input'); input.value = url; document.body.appendChild(input); input.select(); document.execCommand('copy'); document.body.removeChild(input); this.copied = true; setTimeout(() => this.copied = false, 2000); } }" x-on:click="share()">
                        <x-icon name="arrow-right" class="h-5 w-5" />
                        <span x-text="copied ? 'Link copiado!' : 'Copiar link'">Copiar link</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="mx-auto mt-8 grid max-w-7xl grid-cols-1 gap-8 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div class="min-w-0 space-y-6 lg:col-span-2">
                @if (session('status'))
                    <div class="flash-in rounded-2xl border border-brand-200 bg-brand-50 px-5 py-4 text-sm font-medium text-brand-800">{{ session('status') }}</div>
                @endif

                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5 sm:p-8">
                    <h2 class="text-2xl font-semibold text-brand-950">Sobre</h2>
                    @if ($business->description)
                        <p class="mt-4 whitespace-pre-line leading-8 text-slate-700">{{ $business->description }}</p>
                    @else
                        <p class="mt-4 leading-7 text-slate-500">Este perfil ainda não possui uma descrição.</p>
                    @endif
                </div>

                @if ($business->address || $hasStructuredHours || $business->opening_hours)
                    <div class="grid gap-6 {{ ($business->address && ($hasStructuredHours || $business->opening_hours)) ? 'sm:grid-cols-2' : '' }}">
                        @if ($business->address)
                            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5">
                                <h2 class="flex items-center gap-2 text-lg font-semibold text-brand-950"><x-icon name="map-pin" class="h-5 w-5 text-clay-500" />Endereço</h2>
                                <p class="mt-3 leading-7 text-slate-700">{{ collect([$business->address, $business->neighborhood, $business->city.' - '.$business->state])->filter()->implode(', ') }}</p>
                                @if ($mapsUrl)
                                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-brand-700 hover:text-brand-800">Como chegar <x-icon name="arrow-right" class="h-4 w-4" /></a>
                                @endif
                            </div>
                        @endif
                        @if ($hasStructuredHours || $business->opening_hours)
                            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h2 class="flex items-center gap-2 text-lg font-semibold text-brand-950"><x-icon name="clock" class="h-5 w-5 text-sun-500" />Horário</h2>
                                    @if ($hasStructuredHours)
                                        <span @class([
                                            'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold',
                                            'bg-emerald-100 text-emerald-800' => $openingStatus['is_open'],
                                            'bg-slate-100 text-slate-700' => ! $openingStatus['is_open'],
                                        ])>{{ $openingStatus['label'] }}</span>
                                    @endif
                                </div>

                                @if ($hasStructuredHours)
                                    @if ($openingStatus['detail'])
                                        <p class="mt-2 text-sm text-slate-600">{{ $openingStatus['detail'] }}</p>
                                    @endif
                                    <dl class="mt-4 space-y-2 text-sm">
                                        @foreach ($dayLabels as $dayKey => $dayLabel)
                                            @php($intervals = is_array($structuredHours[$dayKey] ?? null) ? $structuredHours[$dayKey] : [])
                                            @php($isToday = $dayKey === $todayKey)
                                            <div @class([
                                                'flex items-start justify-between gap-4 rounded-xl px-2 py-2 -mx-2 border-b border-slate-100 last:border-0',
                                                'bg-brand-50/80 ring-1 ring-brand-100' => $isToday,
                                            ])>
                                                <dt @class(['font-medium', 'text-brand-900' => $isToday, 'text-slate-700' => ! $isToday])>
                                                    <span class="inline-flex items-center gap-2">
                                                        {{ $dayLabel }}
                                                        @if ($isToday)
                                                            <span class="rounded-full bg-brand-100 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-brand-700">Hoje</span>
                                                        @endif
                                                    </span>
                                                </dt>
                                                <dd @class(['text-right', 'font-medium text-brand-900' => $isToday, 'text-slate-600' => ! $isToday])>
                                                    @if ($intervals === [])
                                                        Fechado
                                                    @else
                                                        {{ collect($intervals)->map(fn ($interval) => ($interval['open'] ?? '').' - '.($interval['close'] ?? ''))->implode(', ') }}
                                                    @endif
                                                </dd>
                                            </div>
                                        @endforeach
                                    </dl>
                                @elseif ($business->opening_hours)
                                    <p class="mt-3 whitespace-pre-line leading-7 text-slate-700">{{ $business->opening_hours }}</p>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif

                @if ($hasMap)
                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5 sm:p-8">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="flex items-center gap-2 text-2xl font-semibold text-brand-950"><x-icon name="map-pin" class="h-6 w-6 text-clay-500" />Localização</h2>
                            <div class="flex flex-wrap items-center gap-2 text-sm">
                                @if ($mapsUrl)
                                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 rounded-full bg-cream px-3 py-1.5 font-semibold text-brand-700 ring-1 ring-brand-100 hover:bg-brand-50">Google Maps</a>
                                @endif
                                @if ($wazeUrl)
                                    <a href="{{ $wazeUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 rounded-full bg-cream px-3 py-1.5 font-semibold text-brand-700 ring-1 ring-brand-100 hover:bg-brand-50">Waze</a>
                                @endif
                            </div>
                        </div>
                        @if ($business->address)
                            <p class="mt-3 text-sm leading-6 text-slate-600">{{ collect([$business->address, $business->neighborhood, $business->city.' - '.$business->state])->filter()->implode(', ') }}</p>
                        @endif
                        <div
                            id="business-map"
                            class="mt-4 h-72 overflow-hidden rounded-2xl ring-1 ring-black/5 bg-slate-100"
                            data-has-coords="{{ $hasCoords ? '1' : '0' }}"
                            data-lat="{{ $business->latitude }}"
                            data-lng="{{ $business->longitude }}"
                            data-name="{{ e($business->name) }}"
                            data-address="{{ e($addressQuery) }}"
                        >
                            <div class="flex h-full items-center justify-center text-sm text-slate-500">Carregando mapa…</div>
                        </div>
                    </div>
                @endif

                @if ($business->images->isNotEmpty())
                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5 sm:p-8">
                        <h2 class="text-2xl font-semibold text-brand-950">Fotos</h2>
                        <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($business->images as $image)
                                <img src="{{ $image->url('medium') }}" alt="{{ $image->alt_text ?: $business->name }}" loading="lazy" class="h-40 w-full rounded-2xl object-cover ring-1 ring-black/5">
                            @endforeach
                        </div>
                    </div>
                @endif

                @unless ($business->is_claimed)
                    @include('guide.partials.register-cta')
                @endunless

                @if ($business->posts->isNotEmpty())
                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5 sm:p-8">
                        <h2 class="text-2xl font-semibold text-brand-950">Novidades</h2>
                        <div class="mt-6 space-y-6">
                            @foreach ($business->posts as $post)
                                @php($typeTone = ['promotion' => 'bg-clay-500', 'news' => 'bg-brand-600', 'notice' => 'bg-sun-500'][$post->type->value] ?? 'bg-brand-600')
                                <article class="{{ ! $loop->last ? 'border-b border-slate-100 pb-6' : '' }}">
                                    <div class="flex flex-wrap items-center gap-3 text-xs">
                                        <span class="rounded-full {{ $typeTone }} px-3 py-1 font-bold uppercase tracking-wide text-white">{{ $post->type->label() }}</span>
                                        @if ($post->published_at)
                                            <time datetime="{{ $post->published_at->toISOString() }}" class="text-slate-500">{{ $post->published_at->format('d/m/Y') }}</time>
                                        @endif
                                    </div>
                                    <h3 class="mt-3 font-display text-xl font-semibold text-brand-950">{{ $post->title }}</h3>
                                    <p class="mt-2 whitespace-pre-line leading-7 text-slate-700">{{ $post->body }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif

                @include('guide.partials.reviews')
            </div>

            <aside class="relative z-10 order-first min-w-0 space-y-6 lg:order-none lg:-mt-6">
                <div class="rounded-3xl bg-white p-6 shadow-lg shadow-brand-900/5 ring-1 ring-black/5">
                    <h2 class="text-xl font-semibold text-brand-950">Fale com a empresa</h2>

                    @if ($business->whatsappUrl() || $business->phone)
                        <div class="mt-5 space-y-3">
                            @if ($business->whatsappUrl())
                                <a href="{{ $business->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="press flex w-full items-center justify-center gap-2 rounded-full bg-[#1fa855] px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#178f47]">
                                    <x-icon name="chat" class="h-5 w-5" /> Conversar no WhatsApp
                                </a>
                            @endif
                            @if ($business->phone)
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', \Illuminate\Support\Str::before($business->phone, '/')) }}" class="press flex w-full items-center justify-center gap-2 rounded-full bg-cream px-5 py-3 text-sm font-semibold text-brand-900 ring-1 ring-brand-100 hover:bg-brand-50">
                                    <x-icon name="phone" class="h-5 w-5" /> Ligar: {{ $business->phone }}
                                </a>
                            @endif
                        </div>
                    @endif

                    @if ($business->email || $website || $instagram || $facebook)
                        <ul class="mt-5 space-y-3 border-t border-slate-100 pt-5 text-sm">
                            @if ($business->email)
                                <li class="flex min-w-0 items-center gap-3"><x-icon name="envelope" class="h-5 w-5 shrink-0 text-slate-400" /><a href="mailto:{{ $business->email }}" class="min-w-0 truncate font-medium text-brand-700 hover:text-brand-800" title="{{ $business->email }}">{{ $business->email }}</a></li>
                            @endif
                            @if ($website)
                                <li class="flex min-w-0 items-center gap-3"><x-icon name="globe" class="h-5 w-5 shrink-0 text-slate-400" /><a href="{{ $website }}" target="_blank" rel="noopener noreferrer" class="min-w-0 truncate font-medium text-brand-700 hover:text-brand-800" title="{{ $website }}">{{ \App\Models\Business::urlLabel($website) }}</a></li>
                            @endif
                            @if ($instagram)
                                <li class="flex min-w-0 items-center gap-3"><x-icon name="sparkles" class="h-5 w-5 shrink-0 text-slate-400" /><a href="{{ $instagram }}" target="_blank" rel="noopener noreferrer" class="min-w-0 truncate font-medium text-brand-700 hover:text-brand-800" title="{{ $instagram }}">{{ \App\Models\Business::urlLabel($instagram) }}</a></li>
                            @endif
                            @if ($facebook)
                                <li class="flex min-w-0 items-center gap-3"><x-icon name="users" class="h-5 w-5 shrink-0 text-slate-400" /><a href="{{ $facebook }}" target="_blank" rel="noopener noreferrer" class="min-w-0 truncate font-medium text-brand-700 hover:text-brand-800" title="{{ $facebook }}">{{ \App\Models\Business::urlLabel($facebook) }}</a></li>
                            @endif
                        </ul>
                    @endif

                    @unless ($hasContact)
                        <p class="mt-4 text-sm text-slate-500">Nenhuma informação de contato disponível.</p>
                    @endunless
                </div>

                @include('guide.partials.data-check')

                @unless ($business->is_claimed)
                    <div class="rounded-3xl bg-sun-50 p-6 ring-1 ring-sun-200">
                        <h2 class="text-lg font-semibold text-brand-950">Este negócio é seu?</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-700">O perfil foi criado a partir de dados públicos e ainda não foi reivindicado. Reivindique para atualizar as informações e publicar novidades.</p>
                        <a href="{{ auth()->check() ? route('guide.claim.create', $business) : route('login') }}" class="press mt-4 inline-flex items-center justify-center rounded-full bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">
                            {{ auth()->check() ? 'Reivindicar esta empresa' : 'Entrar para reivindicar' }}
                        </a>
                    </div>
                @endunless
            </aside>
        </div>
    </section>

    @if ($hasMap)
        <script>
            (() => {
                const el = document.getElementById('business-map');
                if (!el) return;

                const hasCoords = el.dataset.hasCoords === '1';
                const lat = parseFloat(el.dataset.lat);
                const lng = parseFloat(el.dataset.lng);
                const name = el.dataset.name || 'Empresa';
                const address = el.dataset.address || '';

                const loadLeaflet = () => new Promise((resolve, reject) => {
                    if (window.L) return resolve(window.L);
                    if (!document.querySelector('link[data-leaflet]')) {
                        const link = document.createElement('link');
                        link.rel = 'stylesheet';
                        link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                        link.setAttribute('data-leaflet', '1');
                        document.head.appendChild(link);
                    }
                    const existing = document.querySelector('script[data-leaflet]');
                    if (existing) {
                        existing.addEventListener('load', () => resolve(window.L), { once: true });
                        existing.addEventListener('error', reject, { once: true });
                        return;
                    }
                    const script = document.createElement('script');
                    script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                    script.defer = true;
                    script.setAttribute('data-leaflet', '1');
                    script.onload = () => resolve(window.L);
                    script.onerror = reject;
                    document.body.appendChild(script);
                });

                const escapeHtml = (value) => String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');

                const init = async () => {
                    if (el.dataset.loaded === '1') return;
                    el.dataset.loaded = '1';

                    if (hasCoords && Number.isFinite(lat) && Number.isFinite(lng)) {
                        try {
                            const L = await loadLeaflet();
                            el.innerHTML = '';
                            const map = L.map(el, { scrollWheelZoom: false }).setView([lat, lng], 16);
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                maxZoom: 19,
                                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                            }).addTo(map);
                            const popup = '<strong>' + escapeHtml(name) + '</strong>' + (address ? '<br>' + escapeHtml(address) : '');
                            L.marker([lat, lng]).addTo(map).bindPopup(popup);
                            setTimeout(() => map.invalidateSize(), 100);
                        } catch (e) {
                            el.innerHTML = '<div class="flex h-full items-center justify-center p-4 text-sm text-slate-500">Não foi possível carregar o mapa.</div>';
                        }
                        return;
                    }

                    if (address) {
                        const iframe = document.createElement('iframe');
                        iframe.title = 'Mapa de ' + name;
                        iframe.src = 'https://maps.google.com/maps?q=' + encodeURIComponent(address) + '&z=15&output=embed';
                        iframe.loading = 'lazy';
                        iframe.referrerPolicy = 'no-referrer-when-downgrade';
                        iframe.className = 'h-full w-full border-0';
                        el.innerHTML = '';
                        el.appendChild(iframe);
                    }
                };

                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver((entries) => {
                        if (entries.some((entry) => entry.isIntersecting)) {
                            observer.disconnect();
                            init();
                        }
                    }, { rootMargin: '200px' });
                    observer.observe(el);
                } else {
                    init();
                }
            })();
        </script>
    @endif
</x-public-layout>
