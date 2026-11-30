<?php

use App\Enums\BusinessStatus;
use App\Models\Business;
use Database\Seeders\InstitutionalPagesSeeder;

it('does not name data providers in the footer', function () {
    $this->get(route('home'))
        ->assertDontSee('Overture Maps Foundation')
        ->assertDontSee('Dados públicos do guia')
        ->assertDontSee('jarinu.sp.gov.br/turismo', false);
});

it('shows friendly portuguese error pages', function () {
    $this->get('/pagina-que-nao-existe-123')
        ->assertNotFound()
        ->assertSee('Página não encontrada')
        ->assertSee('Voltar para o início')
        ->assertDontSee('Not Found');
});

it('has portuguese copy for the common error codes', function (int $code, string $text) {
    $html = view("errors.{$code}")->render();

    expect($html)->toContain($text)->and($html)->toContain('Tem em Jarinu');
})->with([
    [403, 'Acesso negado'],
    [404, 'Página não encontrada'],
    [419, 'A página expirou'],
    [429, 'Muitas tentativas'],
    [500, 'Algo deu errado'],
    [503, 'Voltamos já'],
]);

it('adds share previews to public pages', function () {
    $this->get(route('home'))
        ->assertSee('<meta property="og:title" content="Tem em Jarinu">', false)
        ->assertSee('<meta property="og:image" content="'.url('/og-image.png').'">', false)
        ->assertSee('<meta property="og:locale" content="pt_BR">', false)
        ->assertSee('<meta name="twitter:card" content="summary_large_image">', false);

    expect(filesize(public_path('og-image.png')))->toBeGreaterThan(1000);
});

it('describes a business in its share preview', function () {
    $business = Business::factory()->create(['name' => 'Padaria Central', 'status' => BusinessStatus::PUBLISHED]);

    $this->get(route('guide.show', $business))
        ->assertSee('<meta property="og:title" content="Padaria Central · Tem em Jarinu">', false)
        ->assertSee('Padaria Central em Jarinu', false);
});

it('ships a complete privacy policy', function () {
    $this->seed(InstitutionalPagesSeeder::class);

    $html = $this->get(route('pages.show', 'privacidade'))->assertOk()->getContent();

    expect($html)->not->toContain('Modelo para revisão');
    foreach (['endereço IP', 'avaliações', 'dados públicos encontrados na internet', 'remoção', 'Google Analytics', 'LGPD', 'Hostinger', '/contato'] as $text) {
        expect($html)->toContain($text);
    }
});

it('says the portal is an independent project by a local resident', function () {
    $this->seed(InstitutionalPagesSeeder::class);

    $this->get(route('home'))
        ->assertSee('Projeto independente, feito por um morador de Jarinu')
        ->assertSee('Sem ligação com a Prefeitura, órgãos públicos ou empresas de Jarinu');

    $this->get(route('pages.show', 'sobre'))
        ->assertSee('criado por um morador de Jarinu')
        ->assertSee('nem com empresas da cidade');
});
