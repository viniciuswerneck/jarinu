<?php

use App\Enums\UserRole;
use App\Models\Business;
use App\Models\User;

function actionAdmin(): User
{
    return User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
}

it('renders view, edit and delete as labelled icon buttons', function () {
    Business::factory()->create(['name' => 'Padaria Sol', 'is_claimed' => false]);

    $html = $this->actingAs(actionAdmin())->get(route('admin.businesses.index'))->getContent();

    expect($html)->toContain('aria-label="Ver Padaria Sol"')
        ->and($html)->toContain('aria-label="Editar Padaria Sol"')
        ->and($html)->toContain('aria-label="Apagar Padaria Sol"')
        ->and($html)->toContain("return confirm('Apagar esta empresa? Não dá para desfazer.')")
        ->and($html)->not->toContain('>Editar</a>');
});

it('uses icon buttons in the other admin lists', function (string $route, Closure $make) {
    $make();
    $html = $this->actingAs(actionAdmin())->get(route($route))->getContent();

    expect($html)->toContain('aria-label="Editar ')->not->toContain('>Editar</a>')->not->toContain('>Ver</a>');
})->with([
    ['admin.categories.index', fn () => \App\Models\Category::factory()->create()],
    ['admin.events.index', fn () => \App\Models\Event::factory()->create()],
    ['admin.pages.index', fn () => \App\Models\Page::factory()->create()],
    ['admin.users.index', fn () => User::factory()->create()],
]);

it('still deletes through the icon button', function () {
    $business = Business::factory()->create(['is_claimed' => false]);
    $this->actingAs(actionAdmin())->delete(route('admin.businesses.destroy', $business))->assertRedirect();
    expect(Business::find($business->id))->toBeNull();
});
