<?php

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\Category;
use App\Services\Overture\OverturePlaceImporter;

it('classifies places by name first and overture category second', function (string $name, ?string $overtureCategory, string|false $expected) {
    expect(OverturePlaceImporter::classify($name, $overtureCategory))->toBe($expected);
})->with([
    ['Metalurgica CLA', 'manufacturer', 'industria'],
    ['Marmoraria Domingues', 'supplier_or_distributor', 'industria'],
    ['Floricultura Lirio', 'flowers_and_gifts_store', 'lojas-e-presentes'],
    ['Papelaria O Papelão', null, 'lojas-e-presentes'],
    ['Sítio São Jose', 'shopping_mall', 'sitios-e-chacaras'],
    ['Haras FN', 'farm', 'sitios-e-chacaras'],
    ['ACIJA - Associação Comercial e Industrial de Jarinu', 'social_or_community_service', 'associacoes-e-entidades'],
    ['Pastelaria Tropical', null, 'alimentacao'],
    ['Vita Açai & Cia', null, 'alimentacao'],
    ['Policlínica Jarinu', null, 'saude'],
    ['IG Estética', null, 'beleza-e-estetica'],
    ['Forte Jiu Jitsu', null, 'lazer'],
    ['DaniCell Assistência Técnica', null, 'servicos'],
    ['Padaria Central', 'food_and_beverage_store', 'padarias'],
    ['Roge', null, 'outros'],
    ['Assembleia de Deus setor 55 Jarinu-SP', 'shopping', false],
    ['Instituto Nacional do Seguro Social', 'social_or_community_service', false],
    ['Shopping Vinhedo', 'shopping', false],
    ['Dra. Ana Souza - Jundiaí e Jarinu', 'health_care', 'saude'],
]);

it('moves overture businesses out of Outros and unpublishes the ones that do not belong', function () {
    $categories = collect(['outros', 'industria', 'lojas-e-presentes', 'sitios-e-chacaras', 'associacoes-e-entidades', 'alimentacao', 'servicos'])
        ->mapWithKeys(fn ($slug) => [$slug => Category::query()->where('slug', $slug)->first() ?? Category::factory()->create(['slug' => $slug, 'type' => 'guide'])]);

    $places = [
        ['id' => 'ov-1', 'name' => 'Metalurgica CLA', 'category' => 'manufacturer'],
        ['id' => 'ov-2', 'name' => 'Assembleia de Deus setor 55', 'category' => 'shopping'],
        ['id' => 'ov-3', 'name' => 'Roge', 'category' => null],
        ['id' => 'ov-4', 'name' => 'Loja Reivindicada', 'category' => 'shopping'],
        ['id' => 'ov-5', 'name' => 'Pastelaria Tropical', 'category' => null],
    ];
    $file = tempnam(sys_get_temp_dir(), 'ov').'.json';
    file_put_contents($file, json_encode($places));

    $make = fn (string $id, string $name, array $extra = []) => Business::factory()->create([
        'name' => $name, 'overture_id' => $id, 'source' => OverturePlaceImporter::SOURCE,
        'category_id' => $categories['outros']->id, 'status' => BusinessStatus::PUBLISHED, 'is_claimed' => false, ...$extra,
    ]);
    $metal = $make('ov-1', 'Metalurgica CLA');
    $church = $make('ov-2', 'Assembleia de Deus setor 55');
    $roge = $make('ov-3', 'Roge');
    $claimed = $make('ov-4', 'Loja Reivindicada', ['is_claimed' => true]);
    $elsewhere = $make('ov-5', 'Pastelaria Tropical', ['category_id' => $categories['servicos']->id]);

    $this->artisan('guide:reclassify-outros', ['--file' => $file])
        ->expectsOutputToContain('1 movidos, 1 tirados do ar, 1 continuam em Outros')
        ->assertExitCode(0);

    expect($metal->fresh()->category->slug)->toBe('industria')
        ->and($church->fresh()->status)->toBe(BusinessStatus::DRAFT)
        ->and($roge->fresh()->category->slug)->toBe('outros')
        ->and($claimed->fresh()->category->slug)->toBe('outros')
        ->and($elsewhere->fresh()->category->slug)->toBe('servicos');
});

it('creates the four new guide categories in the database', function () {
    foreach (['industria', 'lojas-e-presentes', 'sitios-e-chacaras', 'associacoes-e-entidades'] as $slug) {
        expect(Category::query()->where('type', 'guide')->where('slug', $slug)->exists())->toBeTrue();
    }
});
