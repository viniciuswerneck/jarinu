<?php

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\User;

it('allows super admin to create guide categories', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
        'name' => 'Farmácias',
        'slug' => 'farmacias',
        'is_active' => true,
    ]);

    $response->assertRedirect(route('admin.categories.index'));
    $this->assertDatabaseHas('categories', ['slug' => 'farmacias', 'name' => 'Farmácias']);
});

it('forbids non-admin users from managing categories', function () {
    $user = User::factory()->create();
    $user->forceFill(['role' => UserRole::USER])->save();

    $this->actingAs($user)->get(route('admin.categories.index'))->assertForbidden();
    $this->actingAs($user)->post(route('admin.categories.store'), [
        'name' => 'Farmácias',
        'slug' => 'farmacias',
        'is_active' => true,
    ])->assertForbidden();
});

it('allows super admin to update a category', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();
    $category = Category::factory()->create(['name' => 'Antigo', 'slug' => 'antigo']);

    $response = $this->actingAs($admin)->put(route('admin.categories.update', $category), [
        'name' => 'Novo Nome',
        'slug' => 'novo-nome',
        'is_active' => false,
    ]);

    $response->assertRedirect(route('admin.categories.index'));
    $this->assertDatabaseHas('categories', [
        'id' => $category->id,
        'name' => 'Novo Nome',
        'slug' => 'novo-nome',
        'is_active' => false,
    ]);
});

it('allows super admin to delete a category', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();
    $category = Category::factory()->create();

    $response = $this->actingAs($admin)->delete(route('admin.categories.destroy', $category));

    $response->assertRedirect(route('admin.categories.index'));
    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

it('returns not found for non-guide categories on admin category endpoints', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();
    $category = Category::factory()->create(['type' => 'news', 'slug' => 'noticias']);

    $this->actingAs($admin)->get(route('admin.categories.edit', $category))->assertNotFound();
    $this->actingAs($admin)->put(route('admin.categories.update', $category), [
        'name' => 'Noticias',
        'slug' => 'noticias-atualizada',
        'is_active' => true,
    ])->assertNotFound();
    $this->actingAs($admin)->delete(route('admin.categories.destroy', $category))->assertNotFound();

    $this->assertDatabaseHas('categories', ['id' => $category->id, 'slug' => 'noticias', 'type' => 'news']);
});

it('allows super admin to manage classified categories separately from guide ones', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();
    Category::factory()->create(['type' => 'guide', 'slug' => 'outros', 'name' => 'Outros do Guia']);

    $this->actingAs($admin)->post(route('admin.categories.store'), [
        'type' => 'classified',
        'name' => 'Outros Classificados',
        'slug' => 'outros',
        'is_active' => true,
    ])->assertRedirect(route('admin.categories.index', ['tipo' => 'classified']));

    $this->assertDatabaseHas('categories', ['type' => 'classified', 'slug' => 'outros']);

    $this->actingAs($admin)->get(route('admin.categories.index', ['tipo' => 'classified']))
        ->assertOk()
        ->assertSee('Outros Classificados')
        ->assertDontSee('Outros do Guia');
});

it('rejects duplicate slugs within the same category type', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();
    Category::factory()->create(['type' => 'classified', 'slug' => 'moveis']);

    $this->actingAs($admin)->post(route('admin.categories.store'), [
        'type' => 'classified',
        'name' => 'Móveis',
        'slug' => 'moveis',
    ])->assertSessionHasErrors('slug');
});

it('rejects unknown category types', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    $this->actingAs($admin)->get(route('admin.categories.index', ['tipo' => 'news']))->assertNotFound();
    $this->actingAs($admin)->post(route('admin.categories.store'), [
        'type' => 'news',
        'name' => 'Notícias',
        'slug' => 'noticias',
    ])->assertSessionHasErrors('type');
});

it('allows super admin to manage event categories', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    $this->actingAs($admin)->post(route('admin.categories.store'), [
        'type' => 'event',
        'name' => 'Festas',
        'slug' => 'festas',
        'is_active' => true,
    ])->assertRedirect(route('admin.categories.index', ['tipo' => 'event']));

    $this->actingAs($admin)->get(route('admin.categories.index', ['tipo' => 'event']))
        ->assertOk()
        ->assertSee('Festas')
        ->assertSee('tipos de evento');
});
