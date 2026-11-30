<?php

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\Category;
use App\Services\Overture\OverturePlaceImporter;

function overturePlace(array $overrides = []): array
{
    return array_merge([
        'id' => (string) Str::uuid(),
        'name' => 'GD Portas e Janelas',
        'category' => 'home_service',
        'confidence' => 0.94,
        'street' => 'Rua Pedro Lorencini, 143',
        'phone' => '+5511919641008',
        'website' => null,
        'email' => null,
        'facebook' => 'https://www.facebook.com/109660190554756',
        'instagram' => null,
        'lat' => -23.1,
        'lon' => -46.72,
    ], $overrides);
}

function writeOvertureFile(array $places): string
{
    $path = tempnam(sys_get_temp_dir(), 'overture').'.json';
    file_put_contents($path, json_encode($places));

    return $path;
}

beforeEach(function () {
    foreach (['construcao-e-reforma', 'padarias', 'mercados', 'outros'] as $slug) {
        Category::factory()->create(['slug' => $slug, 'type' => 'guide']);
    }
});

it('imports places as published businesses with mapped data', function () {
    $place = overturePlace();

    $this->artisan('overture:import-businesses', ['--file' => writeOvertureFile([$place])])
        ->expectsOutputToContain('1 publicados, 0 em rascunho')
        ->assertExitCode(0);

    $business = Business::query()->where('overture_id', $place['id'])->firstOrFail();

    expect($business->name)->toBe('GD Portas e Janelas')
        ->and($business->status)->toBe(BusinessStatus::PUBLISHED)
        ->and($business->source)->toBe(OverturePlaceImporter::SOURCE)
        ->and($business->phone)->toBe('(11) 91964-1008')
        ->and($business->facebook)->toBe('https://www.facebook.com/109660190554756')
        ->and($business->city)->toBe('Jarinu')
        ->and($business->is_claimed)->toBeFalse()
        ->and($business->category->slug)->toBe('construcao-e-reforma');
});

it('imports low confidence places as drafts for admin review', function () {
    $place = overturePlace(['confidence' => 0.3]);

    $this->artisan('overture:import-businesses', ['--file' => writeOvertureFile([$place])])
        ->expectsOutputToContain('0 publicados, 1 em rascunho')
        ->assertExitCode(0);

    expect(Business::query()->where('overture_id', $place['id'])->value('status'))->toBe(BusinessStatus::DRAFT);
});

it('skips places that are not businesses', function () {
    $this->artisan('overture:import-businesses', ['--file' => writeOvertureFile([
        overturePlace(['name' => 'Paróquia São Pedro', 'category' => 'christian_place_of_worship']),
        overturePlace(['name' => 'Prefeitura', 'category' => 'government_office']),
    ])])
        ->expectsOutputToContain('2 fora do escopo')
        ->assertExitCode(0);

    expect(Business::query()->count())->toBe(0);
});

it('skips places already in the guide by name, ignoring accents and case', function () {
    Business::factory()->create(['name' => 'Padaria São José']);

    $this->artisan('overture:import-businesses', ['--file' => writeOvertureFile([
        overturePlace(['name' => 'PADARIA SAO JOSE']),
        overturePlace(['name' => 'Mercado Bom Preço']),
        overturePlace(['name' => 'Mercado Bom Preço']),
    ])])
        ->expectsOutputToContain('0 já importados, 2 já existiam no guia')
        ->assertExitCode(0);
});

it('does not duplicate or overwrite places on a second run', function () {
    $place = overturePlace();
    $file = writeOvertureFile([$place]);

    $this->artisan('overture:import-businesses', ['--file' => $file])->assertExitCode(0);
    Business::query()->where('overture_id', $place['id'])->update(['name' => 'Chavelar (editado pelo admin)']);

    $this->artisan('overture:import-businesses', ['--file' => $file])
        ->expectsOutputToContain('1 já importados')
        ->assertExitCode(0);

    expect(Business::query()->where('overture_id', $place['id'])->value('name'))->toBe('Chavelar (editado pelo admin)');
});

it('picks the category from the name when it is more specific', function () {
    $this->artisan('overture:import-businesses', ['--file' => writeOvertureFile([
        overturePlace(['name' => 'Panificadora Real', 'category' => 'food_and_beverage_store']),
        overturePlace(['name' => 'Loja Sem Categoria', 'category' => null]),
    ])])->assertExitCode(0);

    expect(Business::query()->where('name', 'Panificadora Real')->first()->category->slug)->toBe('padarias')
        ->and(Business::query()->where('name', 'Loja Sem Categoria')->first()->category->slug)->toBe('outros');
});

it('cleans slogans from names and ignores places without name', function () {
    $this->artisan('overture:import-businesses', ['--file' => writeOvertureFile([
        overturePlace(['name' => 'Clínica Bella  | Botox - Preenchimento - Jundiaí e Jarinu']),
        overturePlace(['name' => '   ']),
    ])])
        ->expectsOutputToContain('1 ignorados')
        ->assertExitCode(0);

    $this->assertDatabaseHas('businesses', ['name' => 'Clínica Bella']);
});

it('drops unsafe urls and invalid emails', function () {
    $place = overturePlace(['website' => 'javascript:alert(1)', 'email' => 'nao-e-email']);

    $this->artisan('overture:import-businesses', ['--file' => writeOvertureFile([$place])])->assertExitCode(0);

    $business = Business::query()->where('overture_id', $place['id'])->firstOrFail();
    expect($business->website)->toBeNull()->and($business->email)->toBeNull();
});

it('strips tracking params and drops urls too long to store', function () {
    $place = overturePlace([
        'website' => 'https://loja.com.br/jarinu?utm_source=ig&utm_medium=social&fbclid=abc&page=2',
        'facebook' => 'https://www.facebook.com/'.str_repeat('a', 300),
    ]);

    $this->artisan('overture:import-businesses', ['--file' => writeOvertureFile([$place])])->assertExitCode(0);

    $business = Business::query()->where('overture_id', $place['id'])->firstOrFail();
    expect($business->website)->toBe('https://loja.com.br/jarinu?page=2')->and($business->facebook)->toBeNull();
});

it('fails with a clear error when the file is missing or invalid', function () {
    $this->artisan('overture:import-businesses', ['--file' => '/nao/existe.json'])
        ->expectsOutputToContain('Arquivo não encontrado')
        ->assertExitCode(1);

    $invalid = tempnam(sys_get_temp_dir(), 'overture');
    file_put_contents($invalid, '{"nope": true}');

    $this->artisan('overture:import-businesses', ['--file' => $invalid])
        ->expectsOutputToContain('Arquivo inválido')
        ->assertExitCode(1);
});

it('shows the generic public data notice on imported business pages', function () {
    $business = Business::factory()->create(['source' => OverturePlaceImporter::SOURCE, 'is_claimed' => false]);

    $this->get(route('guide.show', $business))
        ->assertOk()
        ->assertSee('Perfil criado automaticamente a partir de dados públicos da internet')
        ->assertDontSee('Overture Maps');
});

it('formats brazilian phone numbers', function (?string $raw, ?string $expected) {
    expect(OverturePlaceImporter::formatPhone($raw))->toBe($expected);
})->with([
    ['+5511993499024', '(11) 99349-9024'],
    ['+551140164293', '(11) 4016-4293'],
    ['0800 123 4567', '0800 123 4567'],
    [null, null],
]);
