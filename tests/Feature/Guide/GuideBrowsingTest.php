<?php

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\Category;

it('shows published businesses in the public guide', function () {
    $category = Category::factory()->create(['name' => 'Farmácias', 'slug' => 'farmacias']);
    $business = Business::factory()->create([
        'name' => 'Farmácia do Zé',
        'slug' => 'farmacia-do-ze',
        'category_id' => $category->id,
        'status' => BusinessStatus::PUBLISHED,
    ]);

    $this->get(route('guide.index'))->assertOk()->assertSee('Farmácia do Zé');
    $this->get(route('guide.show', $business))->assertOk()->assertSee('Farmácia do Zé');
});

it('lists only published businesses in the guide', function () {
    Business::factory()->create(['name' => 'Aberta LTDA', 'status' => BusinessStatus::PUBLISHED]);
    Business::factory()->create(['name' => 'Rascunho LTDA', 'status' => BusinessStatus::DRAFT]);

    $this->get(route('guide.index'))
        ->assertOk()
        ->assertSee('Aberta LTDA')
        ->assertDontSee('Rascunho LTDA');
});

it('does not show draft business profile', function () {
    $business = Business::factory()->create([
        'slug' => 'rascunho',
        'status' => BusinessStatus::DRAFT,
    ]);

    $this->get(route('guide.show', $business))->assertNotFound();
});

it('filters guide by search and category', function () {
    $farmacias = Category::factory()->create(['name' => 'Farmácias', 'slug' => 'farmacias', 'type' => 'guide', 'is_active' => true]);
    $padarias = Category::factory()->create(['name' => 'Padarias', 'slug' => 'padarias', 'type' => 'guide', 'is_active' => true]);

    Business::factory()->create(['name' => 'Farmácia Central', 'category_id' => $farmacias->id, 'status' => BusinessStatus::PUBLISHED]);
    Business::factory()->create(['name' => 'Padaria Central', 'category_id' => $padarias->id, 'status' => BusinessStatus::PUBLISHED]);
    Business::factory()->create(['name' => 'Farmácia do Bairro', 'category_id' => $farmacias->id, 'status' => BusinessStatus::PUBLISHED]);

    $this->get(route('guide.index', ['q' => 'Central', 'categoria' => 'farmacias']))
        ->assertOk()
        ->assertSee('Farmácia Central')
        ->assertDontSee('Padaria Central')
        ->assertDontSee('Farmácia do Bairro');
});

it('shows unclaimed seal on public business profile', function () {
    $business = Business::factory()->create([
        'name' => 'Empresa Importada',
        'slug' => 'empresa-importada',
        'status' => BusinessStatus::PUBLISHED,
        'is_claimed' => false,
    ]);

    $this->get(route('guide.show', $business))
        ->assertOk()
        ->assertSee('Não reivindicado');
});

it('links business WhatsApp with the Brazilian country code and shows short link labels', function () {
    $business = Business::factory()->create([
        'status' => BusinessStatus::PUBLISHED,
        'whatsapp' => '(11) 98765-4321',
        'website' => 'https://www.padariaexemplo.com.br/institucional/quem-somos',
        'instagram' => 'https://www.instagram.com/padaria.exemplo/',
    ]);

    $this->get(route('guide.show', $business))
        ->assertOk()
        ->assertSee('https://wa.me/5511987654321', false)
        ->assertSee('padariaexemplo.com.br')
        ->assertSee('@padaria.exemplo')
        ->assertDontSee('>https://www.padariaexemplo.com.br/institucional/quem-somos<', false);
});

it('renders pagination labels in Portuguese', function () {
    Business::factory()->count(13)->create(['status' => BusinessStatus::PUBLISHED]);

    $this->get(route('guide.index'))
        ->assertOk()
        ->assertSee('Próxima')
        ->assertDontSee('pagination.next');
});
