@php
    $reviewCount = (int) $business->approved_reviews_count;
    $average = (float) $business->approved_reviews_avg_rating;
@endphp

<div id="avaliacoes" class="scroll-mt-40 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5 sm:p-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <h2 class="text-2xl font-semibold text-brand-950">Avaliações</h2>
        @if ($reviewCount > 0)
            <p class="flex items-center gap-2 text-sm text-slate-600">
                <x-public.stars :rating="$average" />
                <span><strong class="text-lg font-semibold text-brand-950">{{ number_format($average, 1, ',', '') }}</strong> · {{ $reviewCount }} {{ $reviewCount === 1 ? 'avaliação' : 'avaliações' }}</span>
            </p>
        @endif
    </div>

    @if (session('review_status'))
        <p class="flash-in mt-5 rounded-2xl bg-brand-50 px-4 py-3 text-sm font-medium text-brand-800 ring-1 ring-brand-200">{{ session('review_status') }}</p>
    @endif

    @if ($reviewCount === 0)
        <div class="mt-5 flex flex-wrap items-center gap-x-3 gap-y-2 rounded-2xl bg-sun-50 px-5 py-4 ring-1 ring-sun-200">
            <x-public.stars :rating="0" />
            <p class="text-sm font-semibold text-brand-950">Seja o primeiro a avaliar {{ $business->name }}.</p>
        </div>
    @else
        <div class="mt-6 space-y-5">
            @foreach ($business->approvedReviews as $review)
                <article class="{{ ! $loop->last ? 'border-b border-slate-100 pb-5' : '' }}">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm">
                        <x-public.stars :rating="$review->rating" size="h-4 w-4" />
                        <span class="sr-only">{{ $review->rating }} de 5 estrelas</span>
                        <span class="font-semibold text-brand-950">{{ \Illuminate\Support\Str::of($review->user?->name ?? 'Visitante')->explode(' ')->first() }}</span>
                        <time datetime="{{ $review->created_at->toISOString() }}" class="text-slate-500">{{ $review->created_at->format('d/m/Y') }}</time>
                    </div>
                    @if ($review->comment)
                        <p class="mt-2 whitespace-pre-line leading-7 text-slate-700 [overflow-wrap:anywhere]">{{ $review->comment }}</p>
                    @endif
                </article>
            @endforeach
        </div>
    @endif

    <div class="mt-8 border-t border-slate-100 pt-6">
        @guest
            <p class="text-sm text-slate-600">Já foi a {{ $business->name }}? Conte como foi.</p>
            <a href="{{ route('login') }}" class="press mt-3 inline-flex items-center justify-center rounded-full bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">Entrar para avaliar</a>
        @elseif (! auth()->user()->hasVerifiedEmail())
            <p class="text-sm text-slate-600">Confirme seu e-mail para avaliar. Enviamos um link para <strong class="font-semibold text-slate-800">{{ auth()->user()->email }}</strong>.</p>
            <a href="{{ route('verification.notice') }}" class="press mt-3 inline-flex items-center justify-center rounded-full bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">Confirmar e-mail</a>
        @else
            @if ($myReview?->status === \App\Enums\BusinessReviewStatus::PENDING)
                <p class="mb-4 rounded-2xl bg-amber-50 px-4 py-3 text-sm text-amber-800 ring-1 ring-amber-200">Sua avaliação está em análise. Se enviar de novo, ela substitui a anterior.</p>
            @endif
            <form method="POST" action="{{ route('guide.reviews.store', $business) }}" x-data="{ rating: {{ (int) old('rating', $myReview?->rating ?? 0) }} }">
                @csrf
                <fieldset>
                    <legend class="text-sm font-semibold text-brand-950">{{ $myReview ? 'Atualizar sua avaliação' : 'Sua nota' }}</legend>
                    <div class="mt-2 flex items-center gap-1" @mouseleave="$el.dataset.hover = ''">
                        @for ($i = 1; $i <= 5; $i++)
                            <label class="cursor-pointer">
                                <input type="radio" name="rating" value="{{ $i }}" class="peer sr-only" x-model.number="rating" required @checked((int) old('rating', $myReview?->rating) === $i)>
                                <span class="sr-only">{{ $i }} {{ $i === 1 ? 'estrela' : 'estrelas' }}</span>
                                <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="h-8 w-8 rounded transition peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500" :class="rating >= {{ $i }} ? 'text-sun-400' : 'text-slate-200 hover:text-sun-200'"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9l-5.2 2.7 1-5.8L1.5 7.7l5.9-.9L10 1.5z" /></svg>
                            </label>
                        @endfor
                    </div>
                    <x-input-error :messages="$errors->get('rating')" class="mt-2" />
                </fieldset>

                <label for="review-comment" class="mt-4 block text-sm font-semibold text-brand-950">Comentário <span class="font-normal text-slate-500">(opcional)</span></label>
                <textarea id="review-comment" name="comment" rows="3" maxlength="1000" class="mt-2 block w-full rounded-2xl border-slate-200 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" placeholder="Como foi o atendimento, o produto, o preço?">{{ old('comment', $myReview?->comment) }}</textarea>
                <x-input-error :messages="$errors->get('comment')" class="mt-2" />

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <button type="submit" class="press inline-flex items-center justify-center rounded-full bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">Enviar avaliação</button>
                    <p class="text-xs text-slate-500">As avaliações passam por moderação antes de aparecer.</p>
                </div>
            </form>
        @endguest
    </div>
</div>
