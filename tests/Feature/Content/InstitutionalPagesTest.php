<?php

use App\Models\Page;
use App\Models\User;
use Database\Seeders\InstitutionalPagesSeeder;

it('publishes complete terms of use matching the portal rules', function () {
    $this->seed(InstitutionalPagesSeeder::class);

    $this->get(route('pages.show', 'termos-de-uso'))
        ->assertOk()
        ->assertSee('Última atualização: '.InstitutionalPagesSeeder::TERMS_UPDATED_AT)
        ->assertSee('não é o site oficial da Prefeitura de Jarinu', false)
        ->assertSee('30 dias')
        ->assertSee('5 fotos')
        ->assertSee('href="/pagina/privacidade"', false)
        ->assertDontSee('Modelo para revisão');
});

it('does not overwrite institutional pages edited by an admin', function () {
    $this->seed(InstitutionalPagesSeeder::class);
    $admin = User::factory()->create();
    Page::query()->where('slug', 'termos-de-uso')->update(['body' => 'Texto revisado pelo jurídico', 'updated_by' => $admin->id]);

    $this->seed(InstitutionalPagesSeeder::class);

    expect(Page::query()->where('slug', 'termos-de-uso')->value('body'))->toBe('Texto revisado pelo jurídico');
});
