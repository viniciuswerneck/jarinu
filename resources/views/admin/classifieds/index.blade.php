<x-admin-layout>
    <x-slot name="title">Classificados · Tem em Jarinu</x-slot>

    <div class="space-y-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Moderação</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Classificados</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                Anúncios novos e editados só aparecem no portal depois de aprovados aqui. O motivo da recusa é mostrado para quem anunciou.
            </p>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if (session('error') || $errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') ?? $errors->first() }}</div>
        @endif

        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <nav class="flex flex-wrap gap-2" aria-label="Filtrar por status">
                @foreach (\App\Enums\ClassifiedStatus::cases() as $case)
                    <a href="{{ route('admin.classifieds.index', ['status' => $case->value]) }}" @if ($case === $status) aria-current="page" @endif class="{{ $case === $status ? 'bg-brand-700 text-white' : 'bg-white text-slate-700 ring-1 ring-inset ring-slate-200 hover:bg-slate-50' }} inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition">
                        {{ $case->label() }}
                        <span class="{{ $case === $status ? 'bg-white/20' : 'bg-slate-100' }} rounded-full px-2 py-0.5 text-xs">{{ $counts[$case->value] ?? 0 }}</span>
                    </a>
                @endforeach
            </nav>
            <form method="GET" action="{{ route('admin.classifieds.index') }}" class="flex gap-2">
                <input type="hidden" name="status" value="{{ $status->value }}">
                <label for="q" class="sr-only">Buscar por título</label>
                <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Buscar por título" class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:w-64">
                <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Buscar</button>
            </form>
        </div>

        <div class="space-y-4">
            @forelse ($classifieds as $classified)
                <article id="classified-{{ $classified->id }}" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-6 lg:flex-row">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 font-semibold ring-1 ring-inset {{ $classified->status->badgeClasses() }}">{{ $classified->isExpired() ? 'Expirado' : $classified->status->label() }}</span>
                                <span>{{ $classified->category?->name ?? 'Sem categoria' }}</span>
                                <span>·</span>
                                <span>{{ $classified->updated_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <h2 class="mt-3 text-lg font-semibold text-slate-900">{{ $classified->title }}</h2>
                            <p class="text-base font-bold text-slate-800">{{ $classified->formattedPrice() }}</p>
                            <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $classified->description }}</p>

                            @if ($classified->images->isNotEmpty())
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($classified->images as $image)
                                        <a href="{{ $image->url() }}" target="_blank" rel="noopener noreferrer" class="block h-20 w-20 overflow-hidden rounded-md bg-slate-100 ring-1 ring-slate-200">
                                            <img src="{{ $image->url() }}" alt="Foto {{ $loop->iteration }}" class="h-full w-full object-cover">
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            <dl class="mt-4 grid gap-2 text-sm text-slate-600 sm:grid-cols-2">
                                <div><dt class="inline font-medium text-slate-500">Anunciante:</dt> <dd class="inline">{{ $classified->user->name }} ({{ $classified->user->email }})</dd></div>
                                <div><dt class="inline font-medium text-slate-500">Local:</dt> <dd class="inline">{{ collect([$classified->neighborhood, $classified->city])->filter()->implode(', ') }}</dd></div>
                                @if ($classified->whatsapp)
                                    <div><dt class="inline font-medium text-slate-500">WhatsApp:</dt> <dd class="inline">{{ $classified->whatsapp }}</dd></div>
                                @endif
                                @if ($classified->phone)
                                    <div><dt class="inline font-medium text-slate-500">Telefone:</dt> <dd class="inline">{{ $classified->phone }}</dd></div>
                                @endif
                            </dl>

                            @if ($classified->review_notes)
                                <p class="mt-3 text-sm text-slate-500"><span class="font-medium">Nota da moderação:</span> {{ $classified->review_notes }} @if ($classified->reviewer) — {{ $classified->reviewer->name }} @endif</p>
                            @endif
                        </div>

                        <div class="flex shrink-0 flex-col gap-3 lg:w-64">
                            <a href="{{ route('classifieds.show', $classified) }}" target="_blank" class="text-sm font-semibold text-slate-700 hover:text-slate-900">Abrir página do anúncio</a>

                            @if ($classified->status === \App\Enums\ClassifiedStatus::PENDING)
                                <form method="POST" action="{{ route('admin.classifieds.approve', $classified) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-full rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">Aprovar e publicar</button>
                                </form>
                            @endif

                            @if (in_array($classified->status, [\App\Enums\ClassifiedStatus::PENDING, \App\Enums\ClassifiedStatus::PUBLISHED], true))
                                <form method="POST" action="{{ route('admin.classifieds.reject', $classified) }}" class="space-y-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="review_notes_{{ $classified->id }}" class="block text-xs font-medium text-slate-600">{{ $classified->status === \App\Enums\ClassifiedStatus::PUBLISHED ? 'Retirar do ar — motivo' : 'Recusar — motivo' }}</label>
                                    <textarea id="review_notes_{{ $classified->id }}" name="review_notes" rows="2" required class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" placeholder="Ex.: fotos não correspondem ao produto"></textarea>
                                    <button type="submit" class="w-full rounded-md border border-red-300 bg-white px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">{{ $classified->status === \App\Enums\ClassifiedStatus::PUBLISHED ? 'Retirar do ar' : 'Recusar' }}</button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('admin.classifieds.destroy', $classified) }}" onsubmit="return confirm('Excluir definitivamente este anúncio e suas fotos?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-700">Excluir definitivamente</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                    Nenhum anúncio com status "{{ $status->label() }}".
                </div>
            @endforelse
        </div>

        @if ($classifieds->hasPages())
            {{ $classifieds->links() }}
        @endif
    </div>
</x-admin-layout>
