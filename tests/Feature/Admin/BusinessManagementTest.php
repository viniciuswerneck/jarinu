<?php

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessStatus;
use App\Enums\UserRole;
use App\Models\Business;
use App\Models\BusinessClaim;
use App\Models\Category;
use App\Models\User;

function businessAdmin(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    return $admin;
}

it('allows super admin to update any business', function () {
    $business = Business::factory()->create(['name' => 'Antigo']);

    $response = $this->actingAs(businessAdmin())->put(route('admin.businesses.update', $business), [
        'name' => 'Novo Nome',
        'status' => BusinessStatus::PUBLISHED->value,
    ]);

    $response->assertRedirect(route('admin.businesses.edit', $business));
    $this->assertDatabaseHas('businesses', ['id' => $business->id, 'name' => 'Novo Nome']);
});

it('allows super admin to unpublish a business', function () {
    $business = Business::factory()->create(['status' => BusinessStatus::PUBLISHED]);

    $this->actingAs(businessAdmin())->put(route('admin.businesses.update', $business), [
        'name' => $business->name,
        'status' => BusinessStatus::DRAFT->value,
    ])->assertRedirect();

    expect($business->fresh()->status)->toBe(BusinessStatus::DRAFT);
    auth()->logout();
    $this->get(route('guide.show', $business))->assertNotFound();
});

it('allows super admin to inactivate a business, hiding it from the guide', function () {
    $business = Business::factory()->create(['status' => BusinessStatus::PUBLISHED, 'is_claimed' => true]);
    $admin = businessAdmin();

    $this->actingAs($admin)->put(route('admin.businesses.update', $business), [
        'name' => $business->name,
        'status' => BusinessStatus::INACTIVE->value,
    ])->assertSessionHasNoErrors();

    expect($business->fresh()->status)->toBe(BusinessStatus::INACTIVE);
    $this->get(route('admin.businesses.index', ['status' => 'inactive']))->assertOk()->assertSee($business->name)->assertSee('Inativa');
    $this->get(route('guide.show', $business))->assertOk()->assertSee('não está publicada (inativa)');

    auth()->logout();
    $this->get(route('guide.show', $business))->assertNotFound();
    $this->get(route('guide.index'))->assertDontSee($business->name);
});

it('keeps an inactive category when admin saves the business', function () {
    $category = Category::factory()->create(['type' => 'guide', 'is_active' => false]);
    $business = Business::factory()->create(['category_id' => $category->id]);

    $this->actingAs(businessAdmin())->put(route('admin.businesses.update', $business), [
        'name' => $business->name,
        'category_id' => $category->id,
        'status' => BusinessStatus::PUBLISHED->value,
    ])->assertSessionHasNoErrors();

    expect($business->fresh()->category_id)->toBe($category->id);
});

it('does not let admin edit claim ownership or osm identifiers through the form', function () {
    $business = Business::factory()->create(['is_claimed' => false, 'osm_type' => 'node', 'osm_id' => 10]);

    $this->actingAs(businessAdmin())->put(route('admin.businesses.update', $business), [
        'name' => $business->name,
        'status' => BusinessStatus::PUBLISHED->value,
        'is_claimed' => true,
        'osm_id' => 99,
    ])->assertRedirect();

    $business->refresh();
    expect($business->is_claimed)->toBeFalse();
    expect($business->osm_id)->toBe(10);
});

it('rejects an invalid status', function () {
    $business = Business::factory()->create();

    $this->actingAs(businessAdmin())->put(route('admin.businesses.update', $business), [
        'name' => $business->name,
        'status' => 'archived',
    ])->assertSessionHasErrors('status');
});

it('lists and filters businesses for admin', function () {
    Business::factory()->create(['name' => 'Padaria Central', 'status' => BusinessStatus::PUBLISHED, 'is_claimed' => true]);
    Business::factory()->create(['name' => 'Farmácia Rascunho', 'status' => BusinessStatus::DRAFT, 'is_claimed' => false]);

    $admin = businessAdmin();

    $this->actingAs($admin)->get(route('admin.businesses.index'))
        ->assertOk()
        ->assertSee('Padaria Central')
        ->assertSee('Farmácia Rascunho');

    $this->actingAs($admin)->get(route('admin.businesses.index', ['status' => 'draft']))
        ->assertOk()
        ->assertDontSee('Padaria Central')
        ->assertSee('Farmácia Rascunho');

    $this->actingAs($admin)->get(route('admin.businesses.index', ['reivindicada' => 'sim', 'q' => 'Padaria']))
        ->assertOk()
        ->assertSee('Padaria Central')
        ->assertDontSee('Farmácia Rascunho');
});

it('shows responsibles and claims on the admin edit page', function () {
    $owner = User::factory()->create(['name' => 'Maria Dona']);
    $business = Business::factory()->create(['is_claimed' => true]);
    $business->responsibles()->attach($owner->id, ['role' => 'owner']);
    BusinessClaim::factory()->create([
        'business_id' => $business->id,
        'user_id' => $owner->id,
        'responsible_name' => 'Maria Dona',
        'status' => BusinessClaimStatus::APPROVED,
    ]);

    $this->actingAs(businessAdmin())->get(route('admin.businesses.edit', $business))
        ->assertOk()
        ->assertSee('Maria Dona')
        ->assertSee('Aprovada');
});

it('forbids regular users from admin business management', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['name' => 'Original']);

    $this->actingAs($user)->get(route('admin.businesses.index'))->assertForbidden();
    $this->actingAs($user)->put(route('admin.businesses.update', $business), [
        'name' => 'Hackeado',
        'status' => BusinessStatus::PUBLISHED->value,
    ])->assertForbidden();

    expect($business->fresh()->name)->toBe('Original');
});

it('shows real counts on the admin dashboard', function () {
    Business::factory()->count(3)->create(['status' => BusinessStatus::PUBLISHED]);
    Business::factory()->create(['status' => BusinessStatus::DRAFT]);
    BusinessClaim::factory()->count(2)->create(['status' => BusinessClaimStatus::PENDING]);

    $this->actingAs(businessAdmin())->get(route('admin.dashboard'))
        ->assertOk()
        // 3 publicadas + as 2 empresas criadas pelas reivindicações (a factory publica)
        ->assertSeeInOrder(['Empresas publicadas', '5'])
        ->assertSeeInOrder(['Reivindicações', '2']);
});
