@props(['rating' => 0, 'size' => 'h-5 w-5'])

@php($filled = (int) round((float) $rating))
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-0.5']) }} aria-hidden="true">
    @for ($i = 1; $i <= 5; $i++)
        <svg viewBox="0 0 20 20" fill="currentColor" class="{{ $size }} {{ $i <= $filled ? 'text-sun-400' : 'text-slate-200' }}"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9l-5.2 2.7 1-5.8L1.5 7.7l5.9-.9L10 1.5z" /></svg>
    @endfor
</span>
