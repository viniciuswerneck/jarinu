<?php

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\Category;
use App\Services\Osm\OverpassBusinessImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('upserts businesses by osm identifier', function () {
    $importer = app(OverpassBusinessImporter::class);

    $payload = [[
        'type' => 'node',
        'id' => 123,
        'lat' => -23.101,
        'lon' => -46.728,
        'tags' => ['name' => 'Farmácia do Zé', 'shop' => 'pharmacy', 'phone' => '11999990000'],
    ]];

    $importer->importElements($payload);
    $importer->importElements($payload);

    expect(Business::query()->where('osm_type', 'node')->where('osm_id', 123)->count())->toBe(1);
});

it('ignores elements without a name', function () {
    $importer = app(OverpassBusinessImporter::class);

    $result = $importer->importElements([
        ['type' => 'node', 'id' => 10, 'lat' => -23.1, 'lon' => -46.72, 'tags' => ['shop' => 'bakery']],
        ['type' => 'node', 'id' => 11, 'lat' => -23.1, 'lon' => -46.72, 'tags' => ['name' => '  ']],
    ]);

    expect(Business::query()->count())->toBe(0);
    expect($result['ignored'])->toBe(2);
    expect($result['imported'])->toBe(0);
});

it('maps osm tags to business fields and category', function () {
    $category = Category::factory()->create([
        'name' => 'Farmácias',
        'slug' => 'farmacias',
        'type' => 'guide',
        'is_active' => true,
    ]);

    $importer = app(OverpassBusinessImporter::class);

    $importer->importElements([[
        'type' => 'node',
        'id' => 55,
        'lat' => -23.101,
        'lon' => -46.728,
        'tags' => [
            'name' => 'Farmácia Central',
            'shop' => 'pharmacy',
            'phone' => '+55 11 99999-0000',
            'email' => 'contato@farmacia.test',
            'website' => 'https://farmacia.test',
            'opening_hours' => 'Mo-Fr 08:00-18:00',
            'addr:street' => 'Rua Principal',
            'addr:housenumber' => '100',
            'addr:suburb' => 'Centro',
            'addr:city' => 'Jarinu',
        ],
    ]]);

    $business = Business::query()->where('osm_type', 'node')->where('osm_id', 55)->firstOrFail();

    expect($business->name)->toBe('Farmácia Central');
    expect($business->category_id)->toBe($category->id);
    expect($business->phone)->toBe('+55 11 99999-0000');
    expect($business->email)->toBe('contato@farmacia.test');
    expect($business->website)->toBe('https://farmacia.test');
    expect($business->opening_hours)->toBe('Mo-Fr 08:00-18:00');
    expect($business->address)->toBe('Rua Principal, 100');
    expect($business->neighborhood)->toBe('Centro');
    expect($business->city)->toBe('Jarinu');
    expect($business->status)->toBe(BusinessStatus::PUBLISHED);
    expect($business->is_claimed)->toBeFalse();
    expect((float) $business->latitude)->toBe(-23.101);
    expect((float) $business->longitude)->toBe(-46.728);
});

it('updates existing imported business on reimport', function () {
    $importer = app(OverpassBusinessImporter::class);

    $payload = [[
        'type' => 'node',
        'id' => 77,
        'lat' => -23.1,
        'lon' => -46.72,
        'tags' => ['name' => 'Loja Antiga', 'phone' => '1111'],
    ]];

    $importer->importElements($payload);

    $payload[0]['tags']['name'] = 'Loja Nova';
    $payload[0]['tags']['phone'] = '2222';
    $result = $importer->importElements($payload);

    $business = Business::query()->where('osm_type', 'node')->where('osm_id', 77)->firstOrFail();

    expect(Business::query()->where('osm_type', 'node')->where('osm_id', 77)->count())->toBe(1);
    expect($business->name)->toBe('Loja Nova');
    expect($business->phone)->toBe('2222');
    expect($result['updated'])->toBe(1);
    expect($result['imported'])->toBe(0);
});

it('does not overwrite claimed businesses on reimport', function () {
    Business::factory()->create([
        'osm_type' => 'node',
        'osm_id' => 88,
        'name' => 'Nome do Dono',
        'phone' => '9999',
        'is_claimed' => true,
    ]);

    $result = app(OverpassBusinessImporter::class)->importElements([[
        'type' => 'node',
        'id' => 88,
        'tags' => ['name' => 'Nome do OSM', 'phone' => '1111'],
    ]]);

    $business = Business::query()->where('osm_id', 88)->firstOrFail();

    expect($business->name)->toBe('Nome do Dono');
    expect($business->phone)->toBe('9999');
    expect($result['skipped'])->toBe(1);
    expect($result['updated'])->toBe(0);
});
