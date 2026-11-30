<?php

use App\Enums\BusinessPostStatus;
use App\Enums\BusinessPostType;
use App\Enums\BusinessStatus;
use App\Enums\UserRole;
use App\Models\Business;
use App\Models\BusinessPost;
use App\Models\User;

it('allows approved business owner to publish a post', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);

    $response = $this->actingAs($user)->post(route('dashboard.businesses.posts.store', $business), [
        'title' => 'Promoção da semana',
        'body' => 'Descontos especiais.',
        'type' => BusinessPostType::PROMOTION->value,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('business_posts', ['business_id' => $business->id, 'title' => 'Promoção da semana']);
});

it('forbids creating a post when user is not an approved responsible', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);

    $this->actingAs($user)->post(route('dashboard.businesses.posts.store', $business), [
        'title' => 'Não deveria',
        'body' => 'Sem permissão.',
        'type' => BusinessPostType::PROMOTION->value,
    ])->assertForbidden();

    $this->assertDatabaseMissing('business_posts', ['business_id' => $business->id, 'title' => 'Não deveria']);
});

it('allows admin to create a post for any business', function () {
    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
    $business = Business::factory()->create();

    $this->actingAs($admin)->post(route('dashboard.businesses.posts.store', $business), [
        'title' => 'Aviso admin',
        'body' => 'Conteúdo.',
        'type' => BusinessPostType::NOTICE->value,
    ])->assertRedirect();

    $this->assertDatabaseHas('business_posts', ['business_id' => $business->id, 'title' => 'Aviso admin']);
});

it('allows approved responsible to update and delete a post', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create(['is_claimed' => true]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);
    $post = BusinessPost::factory()->for($business)->create([
        'user_id' => $user->id,
        'title' => 'Original',
    ]);

    $this->actingAs($user)->put(route('dashboard.businesses.posts.update', [$business, $post]), [
        'title' => 'Atualizado',
        'body' => $post->body,
        'type' => $post->type->value,
        'status' => $post->status->value,
    ])->assertRedirect();

    $this->assertDatabaseHas('business_posts', ['id' => $post->id, 'title' => 'Atualizado']);

    $this->actingAs($user)->delete(route('dashboard.businesses.posts.destroy', [$business, $post]))
        ->assertRedirect();

    $this->assertDatabaseMissing('business_posts', ['id' => $post->id]);
});

it('lists published posts on the public business page ordered by newest first', function () {
    $business = Business::factory()->create(['status' => BusinessStatus::PUBLISHED]);
    $older = BusinessPost::factory()->for($business)->create([
        'title' => 'Post antigo',
        'status' => BusinessPostStatus::PUBLISHED,
        'published_at' => now()->subDay(),
    ]);
    $newer = BusinessPost::factory()->for($business)->create([
        'title' => 'Post recente',
        'status' => BusinessPostStatus::PUBLISHED,
        'published_at' => now(),
    ]);
    BusinessPost::factory()->for($business)->create([
        'title' => 'Rascunho oculto',
        'status' => BusinessPostStatus::DRAFT,
        'published_at' => null,
    ]);

    $response = $this->get(route('guide.show', $business));

    $response->assertOk();
    $response->assertSeeInOrder(['Post recente', 'Post antigo']);
    $response->assertDontSee('Rascunho oculto');
});
