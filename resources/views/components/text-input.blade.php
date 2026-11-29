@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full rounded-lg border-slate-300 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-brand-600 focus:ring-brand-600']) }}>
