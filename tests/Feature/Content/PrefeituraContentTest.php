<?php

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\Category;
use App\Models\Page;
use Database\Seeders\PrefeituraContentSeeder;

it('seeds real history, services and tourism businesses idempotently', function () {
    $this->seed(PrefeituraContentSeeder::class);
    $this->seed(PrefeituraContentSeeder::class);

    expect(Page::query()->where('section', Page::SECTION_HISTORY)->published()->pluck('slug')->all())
        ->toEqualCanonicalizing(['origem-de-jarinu', 'jarinu-hoje', 'lugares-para-conhecer']);
    expect(Page::query()->where('slug', 'servicos')->value('section'))->toBe(Page::SECTION_INSTITUTIONAL);

    $businesses = Business::query()->where('source', PrefeituraContentSeeder::SOURCE)->get();
    expect($businesses)->toHaveCount(56);
    expect($businesses->whereNull('category_id'))->toHaveCount(0);
    expect($businesses->where('status', BusinessStatus::PUBLISHED)->where('is_claimed', false))->toHaveCount(56);
    expect(Category::query()->where('type', 'guide')->where('slug', 'hospedagem')->exists())->toBeTrue();
});

it('does not overwrite businesses that were claimed by their owners', function () {
    $this->seed(PrefeituraContentSeeder::class);
    $business = Business::query()->where('name', 'Panificadora 17 de Abril')->firstOrFail();
    $business->update(['is_claimed' => true, 'phone' => '(11) 4016-0000']);

    $this->seed(PrefeituraContentSeeder::class);

    expect($business->fresh()->phone)->toBe('(11) 4016-0000');
});

it('shows the data source and the services page publicly', function () {
    $this->seed(PrefeituraContentSeeder::class);
    $business = Business::query()->where('name', 'Restaurante Tia Nilza')->firstOrFail();

    $this->get(route('guide.show', $business))
        ->assertOk()
        ->assertSee('Perfil criado automaticamente a partir de dados públicos da internet')
        ->assertDontSee('Prefeitura de Jarinu (Turismo)')
        ->assertDontSee('https://www.jarinu.sp.gov.br/turismo/gastronomia', false);

    $this->get(route('pages.show', 'servicos'))
        ->assertOk()
        ->assertDontSee('não é o site oficial da Prefeitura', false)
        ->assertSee('(11) 4016-8200')
        ->assertSee('href="https://www.jarinu.sp.gov.br/ouvidoria"', false);

    $this->get(route('history.show', 'jarinu-hoje'))
        ->assertOk()
        ->assertSee('17 de abril de 1949')
        ->assertSee('37.535')
        ->assertDontSee('Fontes:');
});
