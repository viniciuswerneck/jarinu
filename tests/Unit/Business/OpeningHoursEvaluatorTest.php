<?php

use App\Models\Business;
use App\Models\Holiday;
use App\Services\Business\OpeningHoursEvaluator;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

function businessWithHours(?array $structured): Business
{
    return Business::factory()->create([
        'opening_hours_structured' => $structured,
    ]);
}

it('returns unknown when business has no structured hours', function () {
    $business = businessWithHours(null);

    $status = app(OpeningHoursEvaluator::class)->forBusiness($business, CarbonImmutable::parse('2026-12-01 10:00:00', 'America/Sao_Paulo'));

    expect($status['state'])->toBe('unknown')
        ->and($status['is_open'])->toBeFalse();
});

it('returns open with closing detail when now is inside an interval', function () {
    $business = businessWithHours([
        'days' => [
            'mon' => [['open' => '08:00', 'close' => '18:00']],
            'tue' => [['open' => '08:00', 'close' => '18:00']],
            'wed' => [], 'thu' => [], 'fri' => [], 'sat' => [], 'sun' => [],
        ],
    ]);

    $status = app(OpeningHoursEvaluator::class)->forBusiness($business, CarbonImmutable::parse('2026-12-01 10:00:00', 'America/Sao_Paulo')); // Tue

    expect($status['state'])->toBe('open')
        ->and($status['is_open'])->toBeTrue()
        ->and($status['detail'])->toBe('Fecha às 18:00');
});

it('returns closing_soon when 30 minutes or less remain', function () {
    $business = businessWithHours([
        'days' => [
            'mon' => [], 'tue' => [['open' => '08:00', 'close' => '18:00']],
            'wed' => [], 'thu' => [], 'fri' => [], 'sat' => [], 'sun' => [],
        ],
    ]);

    $status = app(OpeningHoursEvaluator::class)->forBusiness($business, CarbonImmutable::parse('2026-12-01 17:30:00', 'America/Sao_Paulo')); // Tue

    expect($status['state'])->toBe('closing_soon')
        ->and($status['is_open'])->toBeTrue();
});

it('returns closed with opens today detail when before next interval same day', function () {
    $business = businessWithHours([
        'days' => [
            'mon' => [], 'tue' => [['open' => '14:00', 'close' => '18:00']],
            'wed' => [], 'thu' => [], 'fri' => [], 'sat' => [], 'sun' => [],
        ],
    ]);

    $status = app(OpeningHoursEvaluator::class)->forBusiness($business, CarbonImmutable::parse('2026-12-01 10:00:00', 'America/Sao_Paulo')); // Tue

    expect($status['state'])->toBe('closed')
        ->and($status['is_open'])->toBeFalse()
        ->and($status['detail'])->toBe('Abre hoje às 14:00');
});

it('returns closed with next business day when day is closed', function () {
    $business = businessWithHours([
        'days' => [
            'mon' => [], 'tue' => [], 'wed' => [['open' => '09:00', 'close' => '17:00']],
            'thu' => [], 'fri' => [], 'sat' => [], 'sun' => [],
        ],
    ]);

    $status = app(OpeningHoursEvaluator::class)->forBusiness($business, CarbonImmutable::parse('2026-12-01 10:00:00', 'America/Sao_Paulo')); // Tue, next is Wed

    expect($status['state'])->toBe('closed')
        ->and($status['is_open'])->toBeFalse()
        ->and($status['detail'])->toContain('09:00');
});

it('returns closed with holiday name on holidays', function () {
    Holiday::factory()->create([
        'name' => 'Aniversário de Jarinu',
        'date' => '2026-12-01',
        'is_recurring' => false,
    ]);

    $business = businessWithHours([
        'days' => [
            'mon' => [], 'tue' => [['open' => '08:00', 'close' => '18:00']],
            'wed' => [], 'thu' => [], 'fri' => [], 'sat' => [], 'sun' => [],
        ],
    ]);

    $status = app(OpeningHoursEvaluator::class)->forBusiness($business, CarbonImmutable::parse('2026-12-01 10:00:00', 'America/Sao_Paulo'));

    expect($status['state'])->toBe('closed')
        ->and($status['is_open'])->toBeFalse()
        ->and($status['label'].' '.$status['detail'])->toContain('Aniversário de Jarinu');
});

it('returns unknown for invalid or malformed structured hours without throwing', function () {
    $business = businessWithHours(['days' => 'invalid']);

    $status = app(OpeningHoursEvaluator::class)->forBusiness($business, CarbonImmutable::parse('2026-12-01 10:00:00', 'America/Sao_Paulo'));

    expect($status['state'])->toBe('unknown')
        ->and($status['is_open'])->toBeFalse();
});

it('returns unknown when structured hours shape is valid but all intervals are invalid', function () {
    $business = businessWithHours([
        'days' => [
            'mon' => [['open' => '99:99', 'close' => 'bad']],
            'tue' => [['open' => '18:00', 'close' => '08:00']],
        ],
    ]);

    $status = app(OpeningHoursEvaluator::class)->forBusiness($business, CarbonImmutable::parse('2026-12-01 10:00:00', 'America/Sao_Paulo'));

    expect($status['state'])->toBe('unknown')
        ->and($status['is_open'])->toBeFalse()
        ->and($status['label'])->toBe('Horário indisponível');
});
