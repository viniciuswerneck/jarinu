<?php

use App\Enums\BusinessStatus;
use App\Enums\UserRole;
use App\Models\Business;
use App\Models\User;

function businessModerator(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    return $admin;
}

it('publishes a draft business', function () {
    $business = Business::factory()->create(['status' => BusinessStatus::DRAFT, 'name' => 'Marmoraria Paiva']);

    $this->actingAs(businessModerator())->patch(route('admin.businesses.publish', $business))
        ->assertRedirect()
        ->assertSessionHas('status', 'Marmoraria Paiva publicada no guia.');

    expect($business->fresh()->status)->toBe(BusinessStatus::PUBLISHED);
});

it('deletes an unclaimed business', function () {
    $business = Business::factory()->create(['status' => BusinessStatus::DRAFT, 'is_claimed' => false]);

    $this->actingAs(businessModerator())->delete(route('admin.businesses.destroy', $business))->assertRedirect();

    expect(Business::query()->find($business->id))->toBeNull();
});

it('deletes from the edit page and goes back to the list', function () {
    $business = Business::factory()->create(['is_claimed' => false]);
    $admin = businessModerator();

    $this->actingAs($admin)->get(route('admin.businesses.edit', $business))
        ->assertOk()
        ->assertSee(route('admin.businesses.destroy', $business), false)
        ->assertSee('Apagar empresa');

    $this->actingAs($admin)->delete(route('admin.businesses.destroy', $business), ['from' => 'edit'])
        ->assertRedirect(route('admin.businesses.index'));

    expect(Business::query()->find($business->id))->toBeNull();
});

it('explains on the edit page why a claimed business cannot be deleted', function () {
    $business = Business::factory()->create(['is_claimed' => true]);

    $this->actingAs(businessModerator())->get(route('admin.businesses.edit', $business))
        ->assertOk()
        ->assertDontSee('name="from" value="edit"', false)
        ->assertSee('não pode ser apagada');
});

it('refuses to delete a claimed business', function () {
    $business = Business::factory()->create(['is_claimed' => true]);

    $this->actingAs(businessModerator())->delete(route('admin.businesses.destroy', $business))
        ->assertSessionHas('error');

    expect(Business::query()->find($business->id))->not->toBeNull();
});

it('publishes and deletes in bulk, skipping claimed ones on delete', function () {
    $drafts = Business::factory()->count(3)->create(['status' => BusinessStatus::DRAFT, 'is_claimed' => false]);
    $claimed = Business::factory()->create(['status' => BusinessStatus::DRAFT, 'is_claimed' => true]);
    $admin = businessModerator();

    $this->actingAs($admin)->post(route('admin.businesses.bulk'), ['action' => 'publish', 'ids' => [$drafts[0]->id, $drafts[1]->id]])
        ->assertSessionHas('status', '2 empresas publicadas.');
    expect($drafts[0]->fresh()->status)->toBe(BusinessStatus::PUBLISHED)
        ->and($drafts[2]->fresh()->status)->toBe(BusinessStatus::DRAFT);

    $this->actingAs($admin)->post(route('admin.businesses.bulk'), ['action' => 'delete', 'ids' => [$drafts[2]->id, $claimed->id]])
        ->assertSessionHas('status', '1 empresa apagada. 1 reivindicada foi mantida.');
    expect(Business::query()->find($drafts[2]->id))->toBeNull()
        ->and(Business::query()->find($claimed->id))->not->toBeNull();
});

it('validates the bulk request', function () {
    $this->actingAs(businessModerator())->post(route('admin.businesses.bulk'), ['action' => 'explode', 'ids' => []])
        ->assertSessionHasErrors(['action', 'ids']);
});

it('shows the moderation controls in the list', function () {
    $draft = Business::factory()->create(['status' => BusinessStatus::DRAFT]);

    $this->actingAs(businessModerator())->get(route('admin.businesses.index', ['status' => 'draft']))
        ->assertSee(route('admin.businesses.publish', $draft), false)
        ->assertSee(route('admin.businesses.destroy', $draft), false)
        ->assertSee('Publicar selecionadas')
        ->assertSee(route('guide.show', $draft), false);
});

it('lets admins preview a draft business page, but not visitors', function () {
    $draft = Business::factory()->create(['status' => BusinessStatus::DRAFT, 'name' => 'Rascunho Teste']);

    $this->get(route('guide.show', $draft))->assertNotFound();

    $this->actingAs(businessModerator())->get(route('guide.show', $draft))
        ->assertOk()
        ->assertSee('Rascunho Teste')
        ->assertSee('Esta empresa não está publicada');
});

it('forbids non admins', function () {
    $business = Business::factory()->create();

    $this->actingAs(User::factory()->create())->patch(route('admin.businesses.publish', $business))->assertForbidden();
    $this->actingAs(User::factory()->create())->post(route('admin.businesses.bulk'), ['action' => 'delete', 'ids' => [$business->id]])->assertForbidden();
});
