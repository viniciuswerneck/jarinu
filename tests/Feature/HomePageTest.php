<?php

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\BusinessPost;
use App\Models\Category;
use App\Models\Classified;
use App\Models\Event;
use App\Models\Page;

it('renders the public home page', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Portal de Jarinu');
    $response->assertSee('Guia');
    $response->assertSee('Agenda');
    $response->assertSee('Classificados');
    $response->assertSee('História');
    $response->assertDontSee('eventos programados');
    $response->assertDontSee('anúncios nos classificados');
    $response->assertDontSee('O que vem por aí em Jarinu');
    $response->assertSee('Anunciar grátis');
});

it('shows real content from every module', function () {
    $pharmacies = Category::factory()->create(['type' => 'guide', 'name' => 'Farmácias', 'slug' => 'farmacias']);
    Category::factory()->create(['type' => 'guide', 'name' => 'Categoria Vazia']);
    $business = Business::factory()->create(['category_id' => $pharmacies->id, 'name' => 'Farmácia Central']);
    BusinessPost::factory()->create(['business_id' => $business->id, 'title' => 'Vacinação sem fila']);

    Event::factory()->create(['title' => 'Festa do Morango']);
    Event::factory()->draft()->create(['title' => 'Evento escondido']);
    Classified::factory()->published()->create(['title' => 'Bicicleta aro 29']);
    Classified::factory()->create(['title' => 'Anúncio pendente']);
    Page::factory()->create(['title' => 'A origem de Jarinu']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Farmácias')
        ->assertSee(route('guide.index', ['categoria' => 'farmacias']), false)
        ->assertDontSee('Categoria Vazia')
        ->assertSee('Festa do Morango')
        ->assertDontSee('Evento escondido')
        ->assertSee('Bicicleta aro 29')
        ->assertDontSee('Anúncio pendente')
        ->assertSee('Vacinação sem fila')
        ->assertSee('A origem de Jarinu');
});

it('does not show posts from unpublished businesses', function () {
    $business = Business::factory()->create(['status' => BusinessStatus::DRAFT]);
    BusinessPost::factory()->create(['business_id' => $business->id, 'title' => 'Post de empresa oculta']);

    $this->get('/')->assertOk()->assertDontSee('Post de empresa oculta');
});

it('shows only the counters that are above zero', function () {
    Business::factory()->create(['status' => BusinessStatus::PUBLISHED]);
    Event::factory()->create();

    $this->get('/')
        ->assertSee('comércio ou serviço no guia')
        ->assertSee('evento programado')
        ->assertDontSee('anúncios nos classificados');
});
