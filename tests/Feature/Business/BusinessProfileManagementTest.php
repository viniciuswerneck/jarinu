<?php

use App\Enums\UserRole;
use App\Models\Business;
use App\Models\User;

it('allows approved responsible to update business profile', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);

    $response = $this->actingAs($user)->put(route('dashboard.businesses.update', $business), [
        'name' => 'Farmácia do Zé',
        'description' => 'Atendimento 24h',
        'phone' => '11999990000',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('businesses', ['id' => $business->id, 'description' => 'Atendimento 24h']);
});

it('forbids editing a claimed business when user is not an approved responsible', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);

    $this->actingAs($user)->put(route('dashboard.businesses.update', $business), [
        'name' => 'Inválido',
        'description' => 'Não deveria atualizar',
        'phone' => '11999990000',
    ])->assertForbidden();

    $this->assertDatabaseMissing('businesses', [
        'id' => $business->id,
        'description' => 'Não deveria atualizar',
    ]);
});

it('allows admin to update any business profile', function () {
    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
    $business = Business::factory()->create(['is_claimed' => false]);

    $response = $this->actingAs($admin)->put(route('dashboard.businesses.update', $business), [
        'name' => 'Atualizada pelo admin',
        'description' => 'Admin editou',
        'phone' => '11999990000',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('businesses', [
        'id' => $business->id,
        'description' => 'Admin editou',
    ]);
});

it('does not allow regular user to change protected business fields', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create([
        'is_claimed' => true,
        'status' => \App\Enums\BusinessStatus::PUBLISHED,
        'osm_id' => 12345,
    ]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);

    $this->actingAs($user)->put(route('dashboard.businesses.update', $business), [
        'name' => 'Nome ok',
        'description' => 'Descrição ok',
        'phone' => '11999990000',
        'osm_id' => 99999,
        'is_claimed' => false,
        'status' => \App\Enums\BusinessStatus::DRAFT->value,
    ])->assertRedirect();

    $business->refresh();
    expect($business->osm_id)->toBe(12345);
    expect($business->is_claimed)->toBeTrue();
    expect($business->status)->toBe(\App\Enums\BusinessStatus::PUBLISHED);
    expect($business->description)->toBe('Descrição ok');
});

it('lists only businesses the user is responsible for', function () {
    $user = User::factory()->create();
    $mine = Business::factory()->create(['name' => 'Minha Empresa']);
    $other = Business::factory()->create(['name' => 'Outra Empresa']);
    $mine->responsibles()->attach($user->id, ['role' => 'owner']);

    $response = $this->actingAs($user)->get(route('dashboard.businesses.index'));

    $response->assertOk();
    $response->assertSee('Minha Empresa');
    $response->assertDontSee('Outra Empresa');
});
