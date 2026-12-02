<?php

use App\Enums\BusinessStatus;
use App\Enums\UserRole;
use App\Models\Business;
use App\Models\User;

it('allows approved responsible to save structured opening hours', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);

    $payload = [
        'name' => $business->name,
        'opening_hours_structured' => [
            'days' => [
                'mon' => [['open' => '08:00', 'close' => '18:00']],
                'tue' => [], 'wed' => [], 'thu' => [], 'fri' => [], 'sat' => [], 'sun' => [],
            ],
        ],
    ];

    $this->actingAs($user)->put(route('dashboard.businesses.update', $business), $payload)
        ->assertRedirect();

    expect($business->fresh()->opening_hours_structured['days']['mon'][0]['open'])->toBe('08:00');
});

it('rejects invalid interval where close is not after open', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);

    $payload = [
        'name' => $business->name,
        'opening_hours_structured' => [
            'days' => [
                'mon' => [['open' => '18:00', 'close' => '08:00']],
                'tue' => [], 'wed' => [], 'thu' => [], 'fri' => [], 'sat' => [], 'sun' => [],
            ],
        ],
    ];

    $this->actingAs($user)->put(route('dashboard.businesses.update', $business), $payload)
        ->assertSessionHasErrors();

    expect($business->fresh()->opening_hours_structured)->toBeNull();
});

it('forbids non-responsible user from saving structured opening hours', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);

    $payload = [
        'name' => $business->name,
        'opening_hours_structured' => [
            'days' => [
                'mon' => [['open' => '08:00', 'close' => '18:00']],
                'tue' => [], 'wed' => [], 'thu' => [], 'fri' => [], 'sat' => [], 'sun' => [],
            ],
        ],
    ];

    $this->actingAs($user)->put(route('dashboard.businesses.update', $business), $payload)
        ->assertForbidden();

    expect($business->fresh()->opening_hours_structured)->toBeNull();
});

it('allows admin to save structured opening hours', function () {
    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
    $business = Business::factory()->create();

    $payload = [
        'name' => $business->name,
        'status' => BusinessStatus::PUBLISHED->value,
        'opening_hours_structured' => [
            'days' => [
                'mon' => [['open' => '09:00', 'close' => '17:00']],
                'tue' => [], 'wed' => [], 'thu' => [], 'fri' => [], 'sat' => [], 'sun' => [],
            ],
        ],
    ];

    $this->actingAs($admin)->put(route('admin.businesses.update', $business), $payload)
        ->assertRedirect(route('admin.businesses.edit', $business));

    expect($business->fresh()->opening_hours_structured['days']['mon'][0]['close'])->toBe('17:00');
});

it('normalizes missing days to empty arrays when saving structured hours', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);

    $payload = [
        'name' => $business->name,
        'opening_hours_structured' => [
            'days' => [
                'mon' => [['open' => '08:00', 'close' => '12:00']],
            ],
        ],
    ];

    $this->actingAs($user)->put(route('dashboard.businesses.update', $business), $payload)
        ->assertRedirect();

    $structured = $business->fresh()->opening_hours_structured;
    expect($structured['days'])->toHaveKeys(['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'])
        ->and($structured['days']['tue'])->toBe([])
        ->and($structured['days']['sun'])->toBe([]);
});

it('keeps legacy opening hours text when saving structured hours', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create([
        'is_claimed' => true,
        'opening_hours' => 'Seg a Sex 8h-18h',
    ]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);

    $payload = [
        'name' => $business->name,
        'opening_hours' => 'Seg a Sex 8h-18h (confirmar feriados)',
        'opening_hours_structured' => [
            'days' => [
                'mon' => [['open' => '08:00', 'close' => '18:00']],
                'tue' => [], 'wed' => [], 'thu' => [], 'fri' => [], 'sat' => [], 'sun' => [],
            ],
        ],
    ];

    $this->actingAs($user)->put(route('dashboard.businesses.update', $business), $payload)
        ->assertRedirect();

    $fresh = $business->fresh();
    expect($fresh->opening_hours)->toBe('Seg a Sex 8h-18h (confirmar feriados)')
        ->and($fresh->opening_hours_structured['days']['mon'][0]['open'])->toBe('08:00');
});
