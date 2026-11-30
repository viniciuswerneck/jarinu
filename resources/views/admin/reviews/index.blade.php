<x-admin-layout>
    <x-slot name="title">Avaliações · Tem em Jarinu</x-slot>

    <div class="space-y-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-700">Guia</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Avaliações</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                Avaliações enviadas pelos moradores. Só as aprovadas aparecem no perfil do comércio e contam na média.
            </p>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        <nav class="flex flex-wrap gap-2" aria-label="Filtrar por status">
            @foreach (\App\Enums\BusinessReviewStatus::cases() as $case)
                <a href="{{ route('admin.reviews.index', ['status' => $case->value]) }}" @if ($case === $status) aria-current="page" @endif class="{{ $case === $status ? 'bg-brand-700 text-white' : 'bg-white text-slate-700 ring-1 ring-inset ring-slate-200 hover:bg-slate-50' }} inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition">
                    {{ $case->label() }}
                    <span class="{{ $case === $status ? 'bg-white/20' : 'bg-slate-100' }} rounded-full px-2 py-0.5 text-xs">{{ $counts[$case->value] ?? 0 }}</span>
                </a>
            @endforeach
        </nav>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <ul class="divide-y divide-slate-100">
                @forelse ($reviews as $review)
                    <li id="review-{{ $review->id }}" class="scroll-mt-24 flex flex-col gap-4 px-6 py-5 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0 text-sm">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                <a href="{{ route('guide.show', $review->business) }}" target="_blank" class="font-semibold text-slate-900 hover:text-brand-700">{{ $review->business->name }}</a>
                                <x-public.stars :rating="$review->rating" size="h-4 w-4" />
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $review->status->badgeClasses() }}">{{ $review->status->label() }}</span>
                            </div>
                            @if ($review->comment)
                                <p class="mt-2 whitespace-pre-line text-slate-700 [overflow-wrap:anywhere]">{{ $review->comment }}</p>
                            @else
                                <p class="mt-2 italic text-slate-400">Sem comentário.</p>
                            @endif
                            <p class="mt-2 text-xs text-slate-500">
                                Por {{ $review->user?->name ?? 'conta removida' }}@if ($review->user) ({{ $review->user->email }})@endif · {{ $review->updated_at->format('d/m/Y H:i') }}
                                @if ($review->reviewer) · moderada por {{ $review->reviewer->name }}@endif
                            </p>
                        </div>
                        <div class="flex shrink-0 gap-2">
                            @if ($review->status === \App\Enums\BusinessReviewStatus::PENDING)
                                <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700">Aprovar</button>
                                </form>
                            @endif
                            @if ($review->status !== \App\Enums\BusinessReviewStatus::REJECTED)
                                <form method="POST" action="{{ route('admin.reviews.reject', $review) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-md bg-white px-3 py-1.5 text-xs font-semibold text-red-600 ring-1 ring-inset ring-red-200 hover:bg-red-50">Recusar</button>
                                </form>
                            @endif
                        </div>
                    </li>
                @empty
                    <li class="px-6 py-12 text-center text-sm text-slate-500">Nenhuma avaliação {{ mb_strtolower($status->label()) }} no momento.</li>
                @endforelse
            </ul>

            @if ($reviews->hasPages())
                <div class="border-t border-slate-200 px-6 py-4">{{ $reviews->links() }}</div>
            @endif
        </section>
    </div>
</x-admin-layout>
