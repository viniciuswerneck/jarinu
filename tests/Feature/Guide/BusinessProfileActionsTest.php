<?php

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\BusinessImage;
use Carbon\Carbon;

afterEach(fn () => Carbon::setTestNow());

it('shows top actions and open now status on business profile', function () {
    Carbon::setTestNow('2026-12-01 10:00:00'); // terça
    $business = Business::factory()->create([
        'status' => BusinessStatus::PUBLISHED,
        'phone' => '11999990000',
        'whatsapp' => '11999990000',
        'latitude' => -23.101,
        'longitude' => -46.728,
        'opening_hours_structured' => [
            'days' => [
                'mon' => [['open' => '08:00', 'close' => '18:00']],
                'tue' => [['open' => '08:00', 'close' => '18:00']],
                'wed' => [], 'thu' => [], 'fri' => [], 'sat' => [], 'sun' => [],
            ],
        ],
    ]);

    $response = $this->get(route('guide.show', $business));

    $response->assertOk();
    $response->assertSee('Aberto agora');
    $response->assertSee('Como chegar');
    $response->assertSee('Copiar link');
    $response->assertSee('tel:11999990000');
});

it('falls back to legacy opening hours text when structured hours are unavailable', function () {
    $business = Business::factory()->create([
        'status' => BusinessStatus::PUBLISHED,
        'opening_hours' => 'Seg a Sex: 08:00 às 18:00',
        'opening_hours_structured' => null,
    ]);

    $response = $this->get(route('guide.show', $business));

    $response->assertOk();
    $response->assertSee('Seg a Sex: 08:00 às 18:00');
    $response->assertDontSee('Aberto agora');
});

it('does not show incorrect open badge when structured hours are malformed', function () {
    Carbon::setTestNow('2026-12-01 10:00:00'); // terça
    $business = Business::factory()->create([
        'status' => BusinessStatus::PUBLISHED,
        'opening_hours' => 'Horário por telefone',
        'opening_hours_structured' => [
            'days' => [
                'tue' => [['open' => '18:00', 'close' => '08:00']],
            ],
        ],
    ]);

    $response = $this->get(route('guide.show', $business));

    $response->assertOk();
    $response->assertDontSee('Aberto agora');
    $response->assertSee('Horário por telefone');
});

it('shows logo in hero and gallery images when present', function () {
    $business = Business::factory()->create([
        'status' => BusinessStatus::PUBLISHED,
        'logo_path' => 'businesses/1/logo/logo.webp',
    ]);
    BusinessImage::factory()->for($business)->create([
        'path' => 'business-images/foto-1.webp',
        'variants' => ['thumb' => 'business-images/foto-1-thumb.webp', 'medium' => 'business-images/foto-1-medium.webp'],
        'position' => 0,
    ]);

    $response = $this->get(route('guide.show', $business));

    $response->assertOk();
    $response->assertSee('businesses/1/logo/logo.webp', false);
    $response->assertSee('business-images/foto-1', false);
});
