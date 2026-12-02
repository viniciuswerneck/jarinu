<?php

namespace App\Services\Business;

use App\Models\Business;
use App\Models\Holiday;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class OpeningHoursEvaluator
{
    private const TIMEZONE = 'America/Sao_Paulo';

    private const DAY_KEYS = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];

    /**
     * @var array<string, string>
     */
    private const WEEKDAY_LABELS = [
        'mon' => 'segunda',
        'tue' => 'terça',
        'wed' => 'quarta',
        'thu' => 'quinta',
        'fri' => 'sexta',
        'sat' => 'sábado',
        'sun' => 'domingo',
    ];

    /**
     * @return array{state:string,label:string,detail:?string,is_open:bool}
     */
    public function forBusiness(Business $business, ?CarbonInterface $now = null): array
    {
        $structured = $business->opening_hours_structured;

        if (! is_array($structured) || ! $this->hasValidShape($structured)) {
            return $this->unknown();
        }

        if (! $this->hasAnyValidInterval($structured)) {
            return $this->unknown();
        }

        $now = $this->normalizeNow($now);
        $holiday = $this->holidayForDate($now);

        if ($holiday instanceof Holiday) {
            $label = 'Fechado hoje (feriado: '.$holiday->name.')';

            return $this->result('closed', $label, $this->nextOpeningDetail($structured, $now, true), false);
        }

        $dayKey = $this->dayKey($now);
        $intervals = $this->intervalsForDay($structured, $dayKey);
        $currentMinutes = ($now->hour * 60) + $now->minute;

        foreach ($intervals as $interval) {
            $open = $this->toMinutes($interval['open']);
            $close = $this->toMinutes($interval['close']);

            if ($open === null || $close === null || $close <= $open) {
                continue;
            }

            if ($currentMinutes >= $open && $currentMinutes < $close) {
                $minutesRemaining = $close - $currentMinutes;
                $closeLabel = $this->formatMinutes($close);

                if ($minutesRemaining <= 30) {
                    return $this->result('closing_soon', 'Aberto agora', 'Fecha às '.$closeLabel, true);
                }

                return $this->result('open', 'Aberto agora', 'Fecha às '.$closeLabel, true);
            }
        }

        $nextToday = $this->nextIntervalToday($intervals, $currentMinutes);
        if ($nextToday !== null) {
            return $this->result('closed', 'Fechado', 'Abre hoje às '.$this->formatMinutes($nextToday), false);
        }

        return $this->result('closed', 'Fechado', $this->nextOpeningDetail($structured, $now, false), false);
    }

    private function normalizeNow(?CarbonInterface $now): CarbonImmutable
    {
        $resolved = $now ? CarbonImmutable::instance($now->toDateTime()) : CarbonImmutable::now(self::TIMEZONE);

        return $resolved->setTimezone(self::TIMEZONE);
    }

    /**
     * @param  array<string, mixed>  $structured
     */
    private function hasValidShape(array $structured): bool
    {
        return array_key_exists('days', $structured) && is_array($structured['days']);
    }

    /**
     * @param  array<string, mixed>  $structured
     */
    private function hasAnyValidInterval(array $structured): bool
    {
        $days = $structured['days'];
        if (! is_array($days)) {
            return false;
        }

        foreach ($days as $intervals) {
            if (! is_array($intervals)) {
                continue;
            }

            foreach ($intervals as $interval) {
                if (! is_array($interval)) {
                    continue;
                }

                $open = $this->toMinutes($interval['open'] ?? null);
                $close = $this->toMinutes($interval['close'] ?? null);

                if ($open !== null && $close !== null && $close > $open) {
                    return true;
                }
            }
        }

        return false;
    }

    private function holidayForDate(CarbonImmutable $date): ?Holiday
    {
        return Holiday::query()
            ->where(function ($query) use ($date): void {
                $query->whereDate('date', $date->toDateString())
                    ->orWhere(function ($recurring) use ($date): void {
                        $recurring->where('is_recurring', true)
                            ->whereMonth('date', $date->month)
                            ->whereDay('date', $date->day);
                    });
            })
            ->first();
    }

    private function dayKey(CarbonImmutable $date): string
    {
        return self::DAY_KEYS[$date->dayOfWeekIso - 1];
    }

    /**
     * @param  array<string, mixed>  $structured
     * @return list<array{open:mixed,close:mixed}>
     */
    private function intervalsForDay(array $structured, string $dayKey): array
    {
        $days = $structured['days'];
        if (! is_array($days)) {
            return [];
        }

        $intervals = $days[$dayKey] ?? [];
        if (! is_array($intervals)) {
            return [];
        }

        $result = [];
        foreach ($intervals as $interval) {
            if (! is_array($interval)) {
                continue;
            }

            $result[] = [
                'open' => $interval['open'] ?? null,
                'close' => $interval['close'] ?? null,
            ];
        }

        usort($result, function (array $a, array $b): int {
            return ($this->toMinutes($a['open']) ?? 0) <=> ($this->toMinutes($b['open']) ?? 0);
        });

        return $result;
    }

    /**
     * @param  list<array{open:mixed,close:mixed}>  $intervals
     */
    private function nextIntervalToday(array $intervals, int $currentMinutes): ?int
    {
        foreach ($intervals as $interval) {
            $open = $this->toMinutes($interval['open']);
            $close = $this->toMinutes($interval['close']);

            if ($open === null || $close === null || $close <= $open) {
                continue;
            }

            if ($currentMinutes < $open) {
                return $open;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $structured
     */
    private function nextOpeningDetail(array $structured, CarbonImmutable $now, bool $skipToday): ?string
    {
        for ($offset = $skipToday ? 1 : 1; $offset <= 7; $offset++) {
            $date = $now->addDays($offset);
            if ($this->holidayForDate($date) instanceof Holiday) {
                continue;
            }

            $intervals = $this->intervalsForDay($structured, $this->dayKey($date));
            foreach ($intervals as $interval) {
                $open = $this->toMinutes($interval['open']);
                $close = $this->toMinutes($interval['close']);

                if ($open === null || $close === null || $close <= $open) {
                    continue;
                }

                $prefix = $offset === 1 ? 'Abre amanhã às ' : 'Abre '.self::WEEKDAY_LABELS[$this->dayKey($date)].' às ';

                return $prefix.$this->formatMinutes($open);
            }
        }

        return null;
    }

    private function toMinutes(mixed $value): ?int
    {
        if (! is_string($value) || ! preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $value, $matches)) {
            return null;
        }

        return ((int) $matches[1] * 60) + (int) $matches[2];
    }

    private function formatMinutes(int $minutes): string
    {
        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;

        return sprintf('%02d:%02d', $hours, $mins);
    }

    /**
     * @return array{state:string,label:string,detail:?string,is_open:bool}
     */
    private function result(string $state, string $label, ?string $detail, bool $isOpen): array
    {
        return [
            'state' => $state,
            'label' => $label,
            'detail' => $detail,
            'is_open' => $isOpen,
        ];
    }

    /**
     * @return array{state:string,label:string,detail:?string,is_open:bool}
     */
    private function unknown(): array
    {
        return $this->result('unknown', 'Horário indisponível', null, false);
    }
}
