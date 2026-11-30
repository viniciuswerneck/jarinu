<x-admin-layout>
    <x-slot name="title">Painel Administrativo · Tem em Jarinu</x-slot>

    @php
        $types = [
            'claims' => ['label' => 'Reivindicações', 'icon' => 'business', 'route' => 'admin.claims.index'],
            'reviews' => ['label' => 'Avaliações', 'icon' => 'star', 'route' => 'admin.reviews.index'],
            'corrections' => ['label' => 'Correções', 'icon' => 'flag', 'route' => 'admin.corrections.index'],
            'contacts' => ['label' => 'Contatos', 'icon' => 'envelope', 'route' => 'admin.contacts.index'],
            'classifieds' => ['label' => 'Classificados', 'icon' => 'classifieds', 'route' => 'admin.classifieds.index'],
        ];
        $remaining = $total - $items->count();
    @endphp

    <div class="space-y-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Visão geral</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Painel Administrativo</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">O que o público mandou e está esperando por você.</p>
        </div>

        <section aria-labelledby="fila-title" class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 id="fila-title" class="text-base font-semibold text-slate-900">Esperando você ({{ $total }})</h2>
                <ul class="mt-4 flex flex-wrap gap-2">
                    @foreach ($types as $key => $type)
                        <li>
                            <a href="{{ route($type['route']) }}" @class([
                                'inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset transition',
                                'bg-amber-50 text-amber-800 ring-amber-200 hover:bg-amber-100' => $counts[$key] > 0,
                                'bg-slate-50 text-slate-500 ring-slate-200 hover:bg-slate-100' => $counts[$key] === 0,
                            ])>
                                <x-admin.icon :name="$type['icon']" class="h-4 w-4" />
                                {{ $type['label'] }}
                                <span class="tabular-nums">{{ $counts[$key] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            @if ($total === 0)
                <div class="px-6 py-12 text-center">
                    <p class="text-lg font-semibold text-green-700">Tudo em dia ✓</p>
                    <p class="mt-1 text-sm text-slate-500">Nenhuma pendência do público.</p>
                </div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($items as $item)
                        <li class="flex items-center gap-4 px-6 py-4">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-50 text-amber-700">
                                <x-admin.icon :name="$types[$item['type']]['icon']" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-slate-900">{{ $item['title'] }}</p>
                                @if ($item['detail'])
                                    <p class="truncate text-sm text-slate-500">{{ $item['detail'] }}</p>
                                @endif
                            </div>
                            <time datetime="{{ $item['waiting_since']->toIso8601String() }}" class="hidden shrink-0 text-xs text-slate-500 sm:block">
                                {{ $item['waiting_since']->locale('pt_BR')->diffForHumans() }}
                            </time>
                            <a href="{{ $item['url'] }}" class="shrink-0 text-sm font-semibold text-brand-700 hover:text-brand-800">Ver</a>
                        </li>
                    @endforeach
                </ul>
                @if ($remaining > 0)
                    <p class="border-t border-slate-100 px-6 py-3 text-sm text-slate-500">e mais {{ $remaining }} {{ $remaining === 1 ? 'pendência' : 'pendências' }}</p>
                @endif
            @endif
        </section>

        <section aria-labelledby="numeros-title">
            <h2 id="numeros-title" class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Portal em números</h2>
            <dl class="mt-3 flex flex-wrap gap-x-8 gap-y-2 text-sm">
                @foreach ($totals as $stat)
                    <div class="flex items-baseline gap-2">
                        <dt class="order-2 text-slate-500"><a href="{{ $stat['url'] }}" class="hover:text-slate-800">{{ $stat['label'] }}</a></dt>
                        <dd class="order-1 font-semibold tabular-nums text-slate-900">{{ $stat['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    </div>
</x-admin-layout>
