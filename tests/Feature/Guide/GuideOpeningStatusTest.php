<?php

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\Category;
use Carbon\Carbon;

afterEach(fn () => Carbon::setTestNow());

it('shows open now badge on guide listing when business is open', function () {
    Carbon::setTestNow('2026-12-01 10:00:00');
    Category::factory()->create(['slug' => 'farmacias', 'name' => 'Farmácias']);
    Business::factory()->create([
        'name' => 'Farmácia Aberta',
        'slug' => 'farmacia-aberta',
        'status' => BusinessStatus::PUBLISHED,
        'opening_hours_structured' => ['days' => ['tue' => [['open' => '08:00', 'close' => '18:00']], 'mon' => [], 'wed' => [], 'thu' => [], 'fri' => [], 'sat' => [], 'sun' => []]],
    ]);

    $this->get(route('guide.index'))->assertOk()->assertSee('Aberto agora');
});
