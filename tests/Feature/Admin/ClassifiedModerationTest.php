<?php

use App\Enums\ClassifiedStatus;
use App\Enums\UserRole;
use App\Models\Classified;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

function moderator(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    return $admin;
}

it('lists pending classifieds first with counts per status', function () {
    Classified::factory()->create(['title' => 'Fogão quatro bocas']);
    Classified::factory()->published()->create(['title' => 'Bicicleta já publicada']);

    $this->actingAs(moderator())->get(route('admin.classifieds.index'))
        ->assertOk()
        ->assertSee('Fogão quatro bocas')
        ->assertDontSee('Bicicleta já publicada');

    $this->actingAs(moderator())->get(route('admin.classifieds.index', ['status' => 'published']))
        ->assertSee('Bicicleta já publicada')
        ->assertDontSee('Fogão quatro bocas');
});

it('publishes a pending classified for thirty days on approval', function () {
    $admin = moderator();
    $classified = Classified::factory()->create();

    $this->actingAs($admin)->patch(route('admin.classifieds.approve', $classified))->assertRedirect();

    $classified->refresh();
    expect($classified->status)->toBe(ClassifiedStatus::PUBLISHED);
    expect($classified->reviewed_by)->toBe($admin->id);
    expect($classified->published_at)->not->toBeNull();
    expect($classified->expires_at->isSameDay(now()->addDays(Classified::LIFETIME_DAYS)))->toBeTrue();

    $this->get(route('classifieds.index'))->assertSee($classified->title);
});

it('only approves pending classifieds', function () {
    $classified = Classified::factory()->create(['status' => ClassifiedStatus::REJECTED]);

    $this->actingAs(moderator())->patch(route('admin.classifieds.approve', $classified))
        ->assertSessionHas('error');

    expect($classified->fresh()->status)->toBe(ClassifiedStatus::REJECTED);
});

it('requires a reason to reject and shows it to the seller', function () {
    $classified = Classified::factory()->create();

    $this->actingAs(moderator())->patch(route('admin.classifieds.reject', $classified), ['review_notes' => ''])
        ->assertSessionHasErrors('review_notes');

    $this->actingAs(moderator())->patch(route('admin.classifieds.reject', $classified), ['review_notes' => 'Produto proibido'])
        ->assertRedirect();

    expect($classified->fresh()->status)->toBe(ClassifiedStatus::REJECTED);

    $this->actingAs($classified->user)->get(route('dashboard.classifieds.index'))
        ->assertSee('Produto proibido');
});

it('takes a published classified down', function () {
    $classified = Classified::factory()->published()->create();

    $this->actingAs(moderator())->patch(route('admin.classifieds.reject', $classified), ['review_notes' => 'Denúncia de golpe']);

    auth()->logout();
    $this->get(route('classifieds.show', $classified))->assertNotFound();
});

it('deletes a classified and its photos', function () {
    Storage::fake('public');
    $classified = Classified::factory()->published()->create();
    $classified->images()->create(['path' => 'classifieds/1/a.jpg', 'position' => 1]);
    Storage::disk('public')->put('classifieds/1/a.jpg', 'img');

    $this->actingAs(moderator())->delete(route('admin.classifieds.destroy', $classified))->assertRedirect();

    $this->assertModelMissing($classified);
    $this->assertDatabaseCount('classified_images', 0);
    Storage::disk('public')->assertMissing('classifieds/1/a.jpg');
});

it('forbids regular users from moderating', function () {
    $user = User::factory()->create();
    $classified = Classified::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)->get(route('admin.classifieds.index'))->assertForbidden();
    $this->actingAs($user)->patch(route('admin.classifieds.approve', $classified))->assertForbidden();

    expect($classified->fresh()->status)->toBe(ClassifiedStatus::PENDING);
});

it('shows pending classifieds count on the admin dashboard', function () {
    Classified::factory()->count(3)->create();

    $this->actingAs(moderator())->get(route('admin.dashboard'))
        ->assertSee('Esperando você (3)')
        ->assertSeeInOrder(['Classificados', '3']);
});
