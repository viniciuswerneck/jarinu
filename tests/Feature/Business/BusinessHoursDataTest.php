<?php

use App\Models\Business;
use App\Models\BusinessImage;
use App\Models\Holiday;

it('casts opening hours structured as array', function () {
    $business = Business::factory()->create([
        'opening_hours_structured' => [
            'days' => ['mon' => [['open' => '08:00', 'close' => '18:00']]],
        ],
    ]);

    expect($business->fresh()->opening_hours_structured)->toBeArray()
        ->and($business->fresh()->opening_hours_structured['days']['mon'][0]['open'])->toBe('08:00');
});

it('has business images relation ordered by position', function () {
    $business = Business::factory()->create();
    BusinessImage::factory()->for($business)->create(['position' => 2]);
    BusinessImage::factory()->for($business)->create(['position' => 1]);

    expect($business->images()->pluck('position')->all())->toBe([1, 2]);
});

it('creates holidays', function () {
    $holiday = Holiday::factory()->create(['name' => 'Aniversário de Jarinu', 'date' => '2026-03-28']);

    expect($holiday->fresh()->name)->toBe('Aniversário de Jarinu');
});
