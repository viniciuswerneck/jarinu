<x-app-layout>
    <x-slot name="title">Minha conta</x-slot>
    <x-slot name="header">
        <h2>Olá, {{ \Illuminate\Support\Str::of(Auth::user()->name)->explode(' ')->first() }}!</h2>
    </x-slot>

    @php
        $claimLabels = [
            'pending' => ['Em análise', 'bg-amber-50 text-amber-700 ring-amber-200'],
            'approved' => ['Aprovada', 'bg-green-50 text-green-700 ring-green-200'],
            'rejected' => ['Recusada', 'bg-red-50 text-red-700 ring-red-200'],
        ];
    @endphp

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        @if (Auth::user()->isAdmin())
            <div class="flex flex-col gap-3 rounded-2xl border border-brand-200 bg-brand-50 p-5 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-brand-900">Você é administrador do portal.</p>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center rounded-lg bg-brand-800 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Abrir administração</a>
            </div>
        @endif

        <section aria-labelledby="anuncios-title" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 id="anuncios-title" class="text-lg font-semibold text-slate-900">Meus anúncios</h3>
                    <p class="mt-1 text-sm text-slate-600">Venda o que você não usa mais nos classificados da cidade.</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('dashboard.classifieds.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Gerenciar</a>
                    <a href="{{ route('dashboard.classifieds.create') }}" class="inline-flex items-center rounded-lg bg-brand-800 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Novo anúncio</a>
                </div>
            </div>
            <dl class="mt-6 grid gap-4 sm:grid-cols-3">
                @foreach ([
                    ['value' => $classifiedStats['published'], 'label' => 'No ar'],
                    ['value' => $classifiedStats['pending'], 'label' => 'Em análise'],
                    ['value' => $classifiedStats['attention'], 'label' => 'Precisam de atenção', 'hint' => 'recusados ou perto de expirar'],
                ] as $stat)
                    <div class="rounded-xl bg-slate-50 p-4">
                        <dt class="text-sm text-slate-600">{{ $stat['label'] }}@isset($stat['hint']) <span class="block text-xs text-slate-400">{{ $stat['hint'] }}</span>@endisset</dt>
                        <dd class="mt-1 text-2xl font-bold text-slate-950">{{ $stat['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section aria-labelledby="empresas-title" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 id="empresas-title" class="text-lg font-semibold text-slate-900">Minhas empresas</h3>
                    <p class="mt-1 text-sm text-slate-600">Perfis do guia que você gerencia.</p>
                </div>
                <a href="{{ route('guide.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Encontrar ou cadastrar empresa</a>
            </div>

            @if ($businesses->isEmpty())
                <p class="mt-6 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">Você ainda não gerencia nenhuma empresa. Encontre a sua no guia e clique em "Reivindicar", ou cadastre uma nova.</p>
            @else
                <ul class="mt-6 divide-y divide-slate-100">
                    @foreach ($businesses as $business)
                        <li class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="font-medium text-slate-900">{{ $business->name }}</p>
                                <p class="text-xs text-slate-500">{{ $business->category?->name ?? 'Sem categoria' }}</p>
                            </div>
                            <div class="flex gap-4 text-sm">
                                <a href="{{ route('dashboard.businesses.edit', $business) }}" class="font-semibold text-brand-700 hover:text-brand-800">Editar perfil</a>
                                <a href="{{ route('dashboard.businesses.posts.index', $business) }}" class="font-semibold text-brand-700 hover:text-brand-800">Postagens</a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if ($claims->isNotEmpty())
                <div class="mt-6 border-t border-slate-100 pt-6">
                    <h4 class="text-sm font-semibold text-slate-900">Minhas solicitações</h4>
                    <ul class="mt-3 space-y-3">
                        @foreach ($claims as $claim)
                            @php([$claimLabel, $claimClasses] = $claimLabels[$claim->status->value])
                            <li class="flex flex-col gap-1 text-sm sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <p class="font-medium text-slate-800">{{ $claim->business->name }} <span class="font-normal text-slate-500">· {{ $claim->is_new_business ? 'cadastro novo' : 'reivindicação' }} · {{ $claim->created_at->format('d/m/Y') }}</span></p>
                                    @if ($claim->review_notes && $claim->status !== \App\Enums\BusinessClaimStatus::APPROVED)
                                        <p class="text-xs text-slate-500">Observação: {{ $claim->review_notes }}</p>
                                    @endif
                                </div>
                                <span class="inline-flex w-fit items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $claimClasses }}">{{ $claimLabel }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
