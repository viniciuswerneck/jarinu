<?php

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\User;

it('suggests similar businesses when registering a new business', function () {
    $user = User::factory()->create();
    Business::factory()->create(['name' => 'Padaria Central', 'slug' => 'padaria-central', 'status' => BusinessStatus::PUBLISHED]);

    $response = $this->actingAs($user)->getJson(route('businesses.register.suggestions', ['name' => 'Padaria Centrl']));

    $response->assertOk();
    $response->assertJsonFragment(['name' => 'Padaria Central']);
});

it('does not suggest non-public businesses', function () {
    $user = User::factory()->create();
    Business::factory()->create(['name' => 'Padaria Rascunho', 'status' => BusinessStatus::DRAFT]);
    Business::factory()->create(['name' => 'Padaria Inativa', 'status' => BusinessStatus::INACTIVE]);
    Business::factory()->create(['name' => 'Padaria Recusada', 'status' => BusinessStatus::REJECTED]);
    Business::factory()->create(['name' => 'Padaria Publicada', 'status' => BusinessStatus::PUBLISHED]);

    $response = $this->actingAs($user)->getJson(route('businesses.register.suggestions', ['name' => 'Padaria']));

    $response->assertOk();
    $response->assertJsonFragment(['name' => 'Padaria Publicada']);
    $response->assertJsonMissing(['name' => 'Padaria Rascunho']);
    $response->assertJsonMissing(['name' => 'Padaria Inativa']);
    $response->assertJsonMissing(['name' => 'Padaria Recusada']);
});

it('returns empty suggestions for empty or strange input without error', function () {
    $user = User::factory()->create();
    Business::factory()->create(['name' => 'Padaria Central', 'status' => BusinessStatus::PUBLISHED]);

    $this->actingAs($user)->getJson(route('businesses.register.suggestions', ['name' => '']))
        ->assertOk()
        ->assertExactJson([]);

    $this->actingAs($user)->getJson(route('businesses.register.suggestions', ['name' => '   ']))
        ->assertOk()
        ->assertExactJson([]);

    $this->actingAs($user)->getJson(route('businesses.register.suggestions', ['name' => '%_\\\'"']))
        ->assertOk();

    $this->actingAs($user)->getJson(route('businesses.register.suggestions', ['name' => ['array']]))
        ->assertOk()
        ->assertExactJson([]);
});

it('requires authentication for suggestions endpoint', function () {
    $this->getJson(route('businesses.register.suggestions', ['name' => 'Padaria']))
        ->assertUnauthorized();
});

it('returns only necessary public fields for suggestions', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create([
        'name' => 'Padaria Central',
        'slug' => 'padaria-central',
        'status' => BusinessStatus::PUBLISHED,
        'is_claimed' => true,
    ]);

    $response = $this->actingAs($user)->getJson(route('businesses.register.suggestions', ['name' => 'Padaria']));

    $response->assertOk();
    $response->assertJsonFragment([
        'name' => 'Padaria Central',
        'slug' => 'padaria-central',
        'url' => route('guide.show', $business),
        'is_claimed' => true,
    ]);
    $response->assertJsonMissingPath('0.email');
    $response->assertJsonMissingPath('0.phone');
    $response->assertJsonMissingPath('0.whatsapp');
});

it('limits suggestions to five results', function () {
    $user = User::factory()->create();
    Business::factory()->count(6)->sequence(
        fn ($sequence) => ['name' => 'Padaria Teste '.($sequence->index + 1), 'slug' => 'padaria-teste-'.($sequence->index + 1)],
    )->create(['status' => BusinessStatus::PUBLISHED]);

    $response = $this->actingAs($user)->getJson(route('businesses.register.suggestions', ['name' => 'Padaria Teste']));

    $response->assertOk();
    expect($response->json())->toHaveCount(5);
});
