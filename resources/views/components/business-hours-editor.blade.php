@props(['business'])

@php
    $dayLabels = [
        'mon' => 'Segunda-feira',
        'tue' => 'Terça-feira',
        'wed' => 'Quarta-feira',
        'thu' => 'Quinta-feira',
        'fri' => 'Sexta-feira',
        'sat' => 'Sábado',
        'sun' => 'Domingo',
    ];

    $raw = old('opening_hours_structured', $business->opening_hours_structured);
    $days = is_array($raw['days'] ?? null) ? $raw['days'] : [];

    $initialDays = [];
    foreach (array_keys($dayLabels) as $key) {
        $intervals = $days[$key] ?? [];
        if (! is_array($intervals)) {
            $intervals = [];
        }

        $normalized = [];
        foreach ($intervals as $interval) {
            if (is_array($interval) && isset($interval['open'], $interval['close'])) {
                $normalized[] = [
                    'open' => (string) $interval['open'],
                    'close' => (string) $interval['close'],
                ];
            }
        }

        $initialDays[] = [
            'key' => $key,
            'label' => $dayLabels[$key],
            'intervals' => $normalized,
        ];
    }
@endphp

<div x-data="{
    days: @js($initialDays),
    addInterval(dayIndex) {
        this.days[dayIndex].intervals.push({ open: '08:00', close: '18:00' });
    },
    removeInterval(dayIndex, intervalIndex) {
        this.days[dayIndex].intervals.splice(intervalIndex, 1);
    },
    clearDay(dayIndex) {
        this.days[dayIndex].intervals = [];
    }
}" class="space-y-4">
    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="block text-sm font-medium text-slate-700">Horário estruturado</p>
            <p class="mt-1 text-xs text-slate-500">Defina os horários para mostrar status como “Aberto agora” no guia. Deixe o dia sem intervalos para marcar como fechado.</p>
        </div>
    </div>

    <input type="hidden" name="opening_hours_structured[timezone]" value="America/Sao_Paulo">

    <div class="space-y-3">
        <template x-for="(day, dayIndex) in days" :key="day.key">
            <div class="rounded-lg border border-slate-200 p-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-800" x-text="day.label"></p>
                        <p class="text-xs text-slate-500" x-show="day.intervals.length === 0">Fechado</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button"
                            class="inline-flex items-center rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                            x-on:click="addInterval(dayIndex)">
                            Adicionar intervalo
                        </button>
                        <button type="button"
                            class="inline-flex items-center rounded-md border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-500 hover:bg-slate-50"
                            x-show="day.intervals.length > 0"
                            x-on:click="clearDay(dayIndex)">
                            Marcar fechado
                        </button>
                    </div>
                </div>

                <div class="mt-3 space-y-2" x-show="day.intervals.length > 0">
                    <template x-for="(interval, intervalIndex) in day.intervals" :key="intervalIndex">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-end">
                            <div class="flex-1">
                                <label class="block text-xs font-medium text-slate-600" :for="'oh-'+day.key+'-'+intervalIndex+'-open'">Abre</label>
                                <input type="time"
                                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm"
                                    :id="'oh-'+day.key+'-'+intervalIndex+'-open'"
                                    :name="'opening_hours_structured[days]['+day.key+']['+intervalIndex+'][open]'"
                                    x-model="interval.open"
                                    required>
                            </div>
                            <div class="flex-1">
                                <label class="block text-xs font-medium text-slate-600" :for="'oh-'+day.key+'-'+intervalIndex+'-close'">Fecha</label>
                                <input type="time"
                                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm"
                                    :id="'oh-'+day.key+'-'+intervalIndex+'-close'"
                                    :name="'opening_hours_structured[days]['+day.key+']['+intervalIndex+'][close]'"
                                    x-model="interval.close"
                                    required>
                            </div>
                            <div>
                                <button type="button"
                                    class="inline-flex items-center rounded-md border border-red-200 px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-50"
                                    x-on:click="removeInterval(dayIndex, intervalIndex)">
                                    Remover
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <template x-for="(interval, intervalIndex) in day.intervals" :key="'err-'+day.key+'-'+intervalIndex">
                    <div class="mt-2 space-y-1">
                        @php
                            // Error rendering is handled below outside Alpine loop via Blade.
                        @endphp
                    </div>
                </template>
            </div>
        </template>
    </div>

    @php
        $structuredErrors = collect($errors->getMessages())
            ->filter(fn ($_, $key) => str_starts_with($key, 'opening_hours_structured'));
    @endphp
    @if ($structuredErrors->isNotEmpty())
        <div class="rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($structuredErrors->flatten() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
