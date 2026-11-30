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

it('rejects approval when business is already claimed', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);
    $claim = BusinessClaim::factory()->create([
        'business_id' => $business->id,
        'user_id' => $user->id,
        'status' => BusinessClaimStatus::PENDING,
    ]);

    $response = $this->actingAs($admin)->patch(route('admin.claims.approve', $claim));

    $response->assertRedirect(route('admin.claims.index'));
    $response->assertSessionHas('error');
    $this->assertDatabaseHas('business_claims', [
        'id' => $claim->id,
        'status' => BusinessClaimStatus::PENDING->value,
        'reviewed_by' => null,
    ]);
    $this->assertDatabaseMissing('business_user', [
        'business_id' => $business->id,
        'user_id' => $user->id,
    ]);
});

it('auto-rejects other pending claims for the same business on approval', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    $business = Business::factory()->create(['is_claimed' => false]);
    $approvedUser = User::factory()->create();
    $otherUser = User::factory()->create();

    $claim = BusinessClaim::factory()->create([
        'business_id' => $business->id,
        'user_id' => $approvedUser->id,
        'status' => BusinessClaimStatus::PENDING,
    ]);
    $otherClaim = BusinessClaim::factory()->create([
        'business_id' => $business->id,
        'user_id' => $otherUser->id,
        'status' => BusinessClaimStatus::PENDING,
    ]);

    $this->actingAs($admin)->patch(route('admin.claims.approve', $claim))->assertRedirect(route('admin.claims.index'));

    $this->assertDatabaseHas('business_claims', [
        'id' => $claim->id,
        'status' => BusinessClaimStatus::APPROVED->value,
    ]);
    $this->assertDatabaseHas('business_claims', [
        'id' => $otherClaim->id,
        'status' => BusinessClaimStatus::REJECTED->value,
        'reviewed_by' => $admin->id,
        'review_notes' => 'Outra reivindicação foi aprovada.',
    ]);
});

it('rejects new business registration with inactive or non-guide category', function () {
    $user = User::factory()->create();
    $inactive = Category::factory()->create(['type' => 'guide', 'is_active' => false]);
    $nonGuide = Category::factory()->create(['type' => 'news', 'is_active' => true]);

    $payload = [
        'name' => 'Nova Empresa',
        'description' => 'Descrição',
        'responsible_name' => 'João',
        'responsible_email' => 'joao@empresa.com',
        'responsible_phone' => '11999990000',
        'proof' => 'CNPJ 00.000.000/0001-00',
    ];

    $this->actingAs($user)
        ->from(route('businesses.register.create'))
        ->post(route('businesses.register.store'), [...$payload, 'category_id' => $inactive->id])
        ->assertRedirect(route('businesses.register.create'))
        ->assertSessionHasErrors('category_id');

    $this->actingAs($user)
        ->from(route('businesses.register.create'))
        ->post(route('businesses.register.store'), [...$payload, 'category_id' => $nonGuide->id])
        ->assertRedirect(route('businesses.register.create'))
        ->assertSessionHasErrors('category_id');

    $this->assertDatabaseMissing('businesses', ['name' => 'Nova Empresa']);
});

it('rolls back approval when a subsequent write fails', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => false]);
    $claim = BusinessClaim::factory()->create([
        'business_id' => $business->id,
        'user_id' => $user->id,
        'status' => BusinessClaimStatus::PENDING,
    ]);

    $thrown = false;
    Business::saving(function (Business $businessBeingSaved) use ($business, &$thrown): void {
        if (! $thrown && $businessBeingSaved->id === $business->id && $businessBeingSaved->is_claimed) {
            $thrown = true;
            throw new RuntimeException('Simulated failure');
        }
    });

    $this->withoutExceptionHandling();

    expect(fn () => $this->actingAs($admin)->patch(route('admin.claims.approve', $claim)))
        ->toThrow(RuntimeException::class, 'Simulated failure');

    $this->assertDatabaseHas('business_claims', [
        'id' => $claim->id,
        'status' => BusinessClaimStatus::PENDING->value,
        'reviewed_by' => null,
    ]);
    expect($business->fresh()->is_claimed)->toBeFalse();
    $this->assertDatabaseMissing('business_user', [
        'business_id' => $business->id,
        'user_id' => $user->id,
    ]);
});

it('marks the draft business as rejected when its registration is rejected', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    $business = Business::factory()->create(['status' => BusinessStatus::DRAFT]);
    $claim = BusinessClaim::factory()->create([
        'business_id' => $business->id,
        'status' => BusinessClaimStatus::PENDING,
        'is_new_business' => true,
    ]);

    $this->actingAs($admin)->patch(route('admin.claims.reject', $claim))->assertRedirect();

    expect($business->fresh()->status)->toBe(BusinessStatus::REJECTED);
    expect($claim->fresh()->status)->toBe(BusinessClaimStatus::REJECTED);
});

it('keeps an existing business published when a claim on it is rejected', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    $business = Business::factory()->create(['status' => BusinessStatus::PUBLISHED]);
    $claim = BusinessClaim::factory()->create([
        'business_id' => $business->id,
        'status' => BusinessClaimStatus::PENDING,
        'is_new_business' => false,
    ]);

    $this->actingAs($admin)->patch(route('admin.claims.reject', $claim))->assertRedirect();

    expect($business->fresh()->status)->toBe(BusinessStatus::PUBLISHED);
});

it('rate limits business submissions per user', function () {
    $user = User::factory()->create();
    $payload = [
        'responsible_name' => 'João',
        'responsible_email' => 'joao@empresa.com',
        'responsible_phone' => '11999990000',
        'proof' => 'CNPJ 00.000.000/0001-00',
    ];

    foreach (range(1, 5) as $i) {
        $this->actingAs($user)
            ->post(route('businesses.register.store'), [...$payload, 'name' => "Empresa {$i}"])
            ->assertRedirect();
    }

    $this->actingAs($user)
        ->post(route('businesses.register.store'), [...$payload, 'name' => 'Empresa 6'])
        ->assertTooManyRequests();
});
