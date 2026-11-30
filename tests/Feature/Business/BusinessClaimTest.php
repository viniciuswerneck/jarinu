<?php

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessStatus;
use App\Enums\UserRole;
use App\Models\Business;
use App\Models\BusinessClaim;
use App\Models\Category;
use App\Models\User;

it('creates a pending claim for an unclaimed business', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => false]);

    $response = $this->actingAs($user)->post(route('businesses.claims.store', $business), [
        'responsible_name' => 'João',
        'responsible_email' => 'joao@empresa.com',
        'responsible_phone' => '11999990000',
        'proof' => 'CNPJ 00.000.000/0001-00',
        'message' => 'Sou responsável.',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('business_claims', [
        'business_id' => $business->id,
        'user_id' => $user->id,
        'status' => BusinessClaimStatus::PENDING->value,
    ]);
});

it('forbids claiming an already claimed business', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);

    $this->actingAs($user)->post(route('businesses.claims.store', $business), [
        'responsible_name' => 'João',
        'responsible_email' => 'joao@empresa.com',
        'responsible_phone' => '11999990000',
        'proof' => 'CNPJ 00.000.000/0001-00',
    ])->assertForbidden();

    $this->assertDatabaseMissing('business_claims', [
        'business_id' => $business->id,
        'user_id' => $user->id,
    ]);
});

it('allows admin to approve a claim', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => false]);
    $claim = BusinessClaim::factory()->create([
        'business_id' => $business->id,
        'user_id' => $user->id,
        'status' => BusinessClaimStatus::PENDING,
    ]);

    $response = $this->actingAs($admin)->patch(route('admin.claims.approve', $claim));

    $response->assertRedirect();
    $this->assertDatabaseHas('business_claims', [
        'id' => $claim->id,
        'status' => BusinessClaimStatus::APPROVED->value,
        'reviewed_by' => $admin->id,
    ]);
    expect($business->fresh()->is_claimed)->toBeTrue();
    $this->assertDatabaseHas('business_user', [
        'business_id' => $business->id,
        'user_id' => $user->id,
    ]);
});

it('allows admin to reject a claim with note', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    $claim = BusinessClaim::factory()->create([
        'status' => BusinessClaimStatus::PENDING,
    ]);

    $response = $this->actingAs($admin)->patch(route('admin.claims.reject', $claim), [
        'review_notes' => 'Comprovação insuficiente.',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('business_claims', [
        'id' => $claim->id,
        'status' => BusinessClaimStatus::REJECTED->value,
        'reviewed_by' => $admin->id,
        'review_notes' => 'Comprovação insuficiente.',
    ]);
    expect($claim->fresh()->business->is_claimed)->toBeFalse();
});

it('creates a draft business and pending claim for new business registration', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['type' => 'guide', 'is_active' => true]);

    $response = $this->actingAs($user)->post(route('businesses.register.store'), [
        'name' => 'Nova Empresa',
        'category_id' => $category->id,
        'description' => 'Descrição',
        'address' => 'Rua A, 123',
        'phone' => '11999990000',
        'responsible_name' => 'João',
        'responsible_email' => 'joao@empresa.com',
        'responsible_phone' => '11999990000',
        'proof' => 'CNPJ 00.000.000/0001-00',
    ]);

    $response->assertRedirect();
    $business = Business::query()->where('name', 'Nova Empresa')->first();
    expect($business)->not->toBeNull();
    expect($business->status)->toBe(BusinessStatus::DRAFT);
    expect($business->is_claimed)->toBeFalse();

    $this->assertDatabaseHas('business_claims', [
        'business_id' => $business->id,
        'user_id' => $user->id,
        'status' => BusinessClaimStatus::PENDING->value,
        'is_new_business' => true,
    ]);
});

it('publishes new business when admin approves its registration claim', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    $user = User::factory()->create();
    $business = Business::factory()->create([
        'status' => BusinessStatus::DRAFT,
        'is_claimed' => false,
    ]);
    $claim = BusinessClaim::factory()->create([
        'business_id' => $business->id,
        'user_id' => $user->id,
        'status' => BusinessClaimStatus::PENDING,
        'is_new_business' => true,
    ]);

    $this->actingAs($admin)->patch(route('admin.claims.approve', $claim))->assertRedirect();

    $business->refresh();
    expect($business->is_claimed)->toBeTrue();
    expect($business->status)->toBe(BusinessStatus::PUBLISHED);
    $this->assertDatabaseHas('business_user', [
        'business_id' => $business->id,
        'user_id' => $user->id,
    ]);
});

it('does not allow regular users to access admin claims', function () {
    $user = User::factory()->create(['role' => UserRole::USER]);

    $this->actingAs($user)->get(route('admin.claims.index'))->assertForbidden();
});
