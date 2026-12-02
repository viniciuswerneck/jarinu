<?php

namespace App\Http\Requests;

use App\Models\Business;
use App\Models\Category;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateBusinessProfileRequest extends FormRequest
{
    /**
     * @var list<string>
     */
    private const DAY_KEYS = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists(Category::class, 'id')->where('type', 'guide')->where('is_active', true),
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'address' => ['nullable', 'string', 'max:255'],
            'neighborhood' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:2'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'facebook' => ['nullable', 'string', 'max:255'],
            'opening_hours' => ['nullable', 'string', 'max:1000'],
            'opening_hours_structured' => ['nullable', 'array'],
            'opening_hours_structured.days' => ['nullable', 'array'],
            'opening_hours_structured.days.mon' => ['nullable', 'array'],
            'opening_hours_structured.days.tue' => ['nullable', 'array'],
            'opening_hours_structured.days.wed' => ['nullable', 'array'],
            'opening_hours_structured.days.thu' => ['nullable', 'array'],
            'opening_hours_structured.days.fri' => ['nullable', 'array'],
            'opening_hours_structured.days.sat' => ['nullable', 'array'],
            'opening_hours_structured.days.sun' => ['nullable', 'array'],
            'opening_hours_structured.days.*.*.open' => ['required', 'date_format:H:i'],
            'opening_hours_structured.days.*.*.close' => ['required', 'date_format:H:i'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_logo' => ['nullable', 'boolean'],
            'gallery' => ['nullable', 'array', 'max:8'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['integer'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $business = $this->route('business');
                if ($business instanceof Business) {
                    $existing = $business->images()->count();
                    $removeIds = collect($this->input('remove_gallery', []))
                        ->filter(fn ($id) => is_numeric($id))
                        ->map(fn ($id) => (int) $id)
                        ->all();
                    $removing = $removeIds === [] ? 0 : $business->images()->whereIn('id', $removeIds)->count();
                    $newFiles = is_array($this->file('gallery')) ? count($this->file('gallery')) : 0;
                    $total = $existing - $removing + $newFiles;

                    if ($total > 8) {
                        $validator->errors()->add('gallery', 'A empresa pode ter no máximo 8 fotos na galeria.');
                    }
                }

                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $structured = $this->input('opening_hours_structured');
                if (! is_array($structured)) {
                    return;
                }

                $days = $structured['days'] ?? [];
                if (! is_array($days)) {
                    return;
                }

                foreach (self::DAY_KEYS as $day) {
                    $intervals = $days[$day] ?? [];
                    if (! is_array($intervals)) {
                        continue;
                    }

                    foreach ($intervals as $index => $interval) {
                        if (! is_array($interval)) {
                            continue;
                        }

                        $open = $interval['open'] ?? null;
                        $close = $interval['close'] ?? null;

                        if (! is_string($open) || ! is_string($close)) {
                            continue;
                        }

                        if ($this->toMinutes($close) <= $this->toMinutes($open)) {
                            $validator->errors()->add(
                                "opening_hours_structured.days.{$day}.{$index}.close",
                                'O horário de fechamento deve ser depois do horário de abertura.',
                            );
                        }
                    }
                }
            },
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->exists('opening_hours_structured')) {
            return;
        }

        $structured = $this->input('opening_hours_structured');

        if ($structured === '' || $structured === null) {
            $this->merge(['opening_hours_structured' => null]);

            return;
        }

        if (! is_array($structured)) {
            return;
        }

        $days = $structured['days'] ?? [];
        if (! is_array($days)) {
            $days = [];
        }

        $normalizedDays = [];
        foreach (self::DAY_KEYS as $day) {
            $intervals = $days[$day] ?? [];
            $normalizedDays[$day] = is_array($intervals) ? array_values($intervals) : [];
        }

        $structured['days'] = $normalizedDays;
        $structured['timezone'] = $structured['timezone'] ?? 'America/Sao_Paulo';

        $this->merge(['opening_hours_structured' => $structured]);
    }

    /**
     * @return array<string, mixed>
     */
    public function validated($key = null, $default = null): array
    {
        $validated = parent::validated($key, $default);

        if (is_array($key) || $key !== null) {
            return $validated;
        }

        unset($validated['logo'], $validated['remove_logo'], $validated['gallery'], $validated['remove_gallery']);

        if (! $this->exists('opening_hours_structured')) {
            unset($validated['opening_hours_structured']);

            return $validated;
        }

        $structured = $validated['opening_hours_structured'] ?? null;
        if (is_array($structured)) {
            $validated['opening_hours_structured'] = $this->normalizeStructuredHours($structured);
        }

        return $validated;
    }

    /**
     * @param  array<string, mixed>  $structured
     * @return array{timezone:string,days:array<string, list<array{open:string,close:string}>>}
     */
    private function normalizeStructuredHours(array $structured): array
    {
        $days = $structured['days'] ?? [];
        $normalizedDays = [];

        foreach (self::DAY_KEYS as $day) {
            $intervals = is_array($days) ? ($days[$day] ?? []) : [];
            $normalizedIntervals = [];

            if (is_array($intervals)) {
                foreach (array_values($intervals) as $interval) {
                    if (! is_array($interval)) {
                        continue;
                    }

                    $open = $interval['open'] ?? null;
                    $close = $interval['close'] ?? null;

                    if (is_string($open) && is_string($close)) {
                        $normalizedIntervals[] = [
                            'open' => $open,
                            'close' => $close,
                        ];
                    }
                }
            }

            $normalizedDays[$day] = $normalizedIntervals;
        }

        return [
            'timezone' => is_string($structured['timezone'] ?? null) ? $structured['timezone'] : 'America/Sao_Paulo',
            'days' => $normalizedDays,
        ];
    }

    private function toMinutes(string $value): int
    {
        [$hours, $minutes] = array_map(intval(...), explode(':', $value));

        return ($hours * 60) + $minutes;
    }
}
