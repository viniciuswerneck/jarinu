@props(['dark' => false, 'compact' => false])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <svg class="h-11 w-11 shrink-0" viewBox="0 0 48 48" aria-hidden="true">
        <rect width="48" height="48" rx="14" fill="{{ $dark ? '#fbf8f1' : '#1f7a4d' }}" />
        <circle cx="31" cy="19" r="7" fill="#f2b33d" />
        <path d="M0 34c7-7 13-9 19-6s10 3 15-2 10-5 14-2v10a14 14 0 0 1-14 14H14A14 14 0 0 1 0 34Z" fill="{{ $dark ? '#1f7a4d' : '#4fb076' }}" />
        <path d="M0 39c8-4 15-5 22-2s13 2 19-2c3-2 5-2 7-1v4a14 14 0 0 1-14 10H14A14 14 0 0 1 0 39Z" fill="{{ $dark ? '#154f34' : '#154f34' }}" />
    </svg>
    @unless ($compact)
        <span class="flex flex-col leading-none">
            <span class="text-[0.68rem] font-semibold uppercase tracking-[0.26em] {{ $dark ? 'text-sun-300' : 'text-clay-500' }}">Portal de</span>
            <span class="font-display text-2xl font-semibold tracking-tight {{ $dark ? 'text-white' : 'text-brand-900' }}">Jarinu</span>
        </span>
    @endunless
</span>
