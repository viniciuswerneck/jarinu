@csrf

<div class="space-y-6">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Nome</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $holiday->name ?? '') }}"
            required
            class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm"
        >
        @error('name')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="date" class="block text-sm font-medium text-slate-700">Data</label>
        <input
            id="date"
            name="date"
            type="date"
            value="{{ old('date', isset($holiday) && $holiday->date ? $holiday->date->format('Y-m-d') : '') }}"
            required
            class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm"
        >
        @error('date')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-start gap-3">
        <input
            id="is_recurring"
            name="is_recurring"
            type="checkbox"
            value="1"
            @checked(old('is_recurring', $holiday->is_recurring ?? false))
            class="mt-1 h-4 w-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500"
        >
        <div>
            <label for="is_recurring" class="text-sm font-medium text-slate-700">Repete todo ano</label>
            <p class="text-xs text-slate-500">Feriados recorrentes são considerados todos os anos na mesma data.</p>
        </div>
    </div>
    @error('is_recurring')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">
        {{ $submitLabel }}
    </button>
    <a href="{{ route('admin.holidays.index') }}" class="inline-flex items-center justify-center rounded-md px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">
        Cancelar
    </a>
</div>
