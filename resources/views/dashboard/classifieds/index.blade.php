<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">Meus anúncios</h2>
            <a href="{{ route('dashboard.classifieds.create') }}" class="inline-flex items-center rounded-md bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">Novo anúncio</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="flash-in rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
            @endif

            @forelse ($classifieds as $classified)
                <article class="flex flex-col gap-4 overflow-hidden bg-white p-4 shadow-sm sm:flex-row sm:rounded-lg">
                    <div class="h-28 w-full shrink-0 overflow-hidden rounded-md bg-slate-100 sm:w-36">
                        @if ($classified->coverImage)
                            <img src="{{ $classified->coverImage->url() }}" alt="" class="h-full w-full object-cover">
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($classified->isExpired())
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">Expirado</span>
                            @else
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $classified->status->badgeClasses() }}">{{ $classified->status->label() }}</span>
                            @endif
                            <span class="text-xs text-slate-500">{{ $classified->category?->name }}</span>
                        </div>
                        <h3 class="mt-2 truncate text-base font-semibold text-slate-900">{{ $classified->title }}</h3>
                        <p class="text-sm font-semibold text-slate-700">{{ $classified->formattedPrice() }}</p>

                        @if ($classified->status === \App\Enums\ClassifiedStatus::REJECTED && $classified->review_notes)
                            <p class="mt-2 rounded-md bg-red-50 px-3 py-2 text-sm text-red-700"><strong>Motivo da recusa:</strong> {{ $classified->review_notes }}</p>
                        @elseif ($classified->status === \App\Enums\ClassifiedStatus::PUBLISHED && $classified->expires_at)
                            <p class="mt-1 text-xs text-slate-500">{{ $classified->isExpired() ? 'Expirou em' : 'Expira em' }} {{ $classified->expires_at->format('d/m/Y') }}</p>
                        @elseif ($classified->status === \App\Enums\ClassifiedStatus::PAUSED && $classified->expires_at)
                            <p class="mt-1 text-xs text-slate-500">Pausado · {{ $classified->expires_at->isPast() ? 'Expirou em' : 'Expira em' }} {{ $classified->expires_at->format('d/m/Y') }}</p>
                        @endif

                        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
                            <a href="{{ route('classifieds.show', $classified) }}" class="font-semibold text-brand-700 hover:text-brand-800">{{ $classified->isVisible() ? 'Ver anúncio' : 'Pré-visualizar' }}</a>
                            @if ($classified->status !== \App\Enums\ClassifiedStatus::CLOSED)
                                <a href="{{ route('dashboard.classifieds.edit', $classified) }}" class="font-semibold text-brand-700 hover:text-brand-800">Editar</a>
                            @endif
                            @if ($classified->status === \App\Enums\ClassifiedStatus::PUBLISHED)
                                <form method="POST" action="{{ route('dashboard.classifieds.pause', $classified) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="font-semibold text-sky-700 hover:text-sky-800">Pausar</button>
                                </form>
                            @endif
                            @if ($classified->status === \App\Enums\ClassifiedStatus::PAUSED)
                                <form method="POST" action="{{ route('dashboard.classifieds.unpause', $classified) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="font-semibold text-green-700 hover:text-green-800">Reativar</button>
                                </form>
                            @endif
                            @if ($classified->canBeRenewed())
                                <form method="POST" action="{{ route('dashboard.classifieds.renew', $classified) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="font-semibold text-green-700 hover:text-green-800">Renovar por {{ \App\Models\Classified::LIFETIME_DAYS }} dias</button>
                                </form>
                            @endif
                            @if (in_array($classified->status, [\App\Enums\ClassifiedStatus::PUBLISHED, \App\Enums\ClassifiedStatus::PENDING], true))
                                <form method="POST" action="{{ route('dashboard.classifieds.close', $classified) }}" onsubmit="return confirm('Encerrar este anúncio? Ele sairá dos classificados.')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="font-semibold text-slate-600 hover:text-slate-800">Marcar como vendido</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('dashboard.classifieds.destroy', $classified) }}" onsubmit="return confirm('Excluir este anúncio definitivamente?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-semibold text-red-600 hover:text-red-700">Excluir</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="bg-white p-10 text-center border border-slate-200 shadow-sm sm:rounded-2xl">
                    <p class="text-sm text-slate-600">Você ainda não publicou nenhum anúncio. Anunciar no Tem em Jarinu é grátis.</p>
                    <a href="{{ route('dashboard.classifieds.create') }}" class="mt-4 inline-flex items-center rounded-md bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">Criar meu primeiro anúncio</a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
