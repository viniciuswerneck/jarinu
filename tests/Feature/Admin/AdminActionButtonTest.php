<?php

use App\Enums\UserRole;
use App\Models\Business;
use App\Models\Category;
use App\Models\Classified;
use App\Models\Event;
use App\Models\Page;
use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Js;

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
        ->and($html)->toContain('return confirm('.Js::from('Apagar esta empresa? Não dá para desfazer.').')')
        ->and($html)->not->toContain('>Editar</a>');
});

it('uses icon buttons in the other admin lists', function (string $route, Closure $make) {
    $make();
    $html = $this->actingAs(actionAdmin())->get(route($route))->getContent();

    expect($html)->toContain('aria-label="Editar ')->not->toContain('>Editar</a>')->not->toContain('>Ver</a>');
})->with([
    ['admin.categories.index', fn () => Category::factory()->create()],
    ['admin.events.index', fn () => Event::factory()->create()],
    ['admin.pages.index', fn () => Page::factory()->create()],
    ['admin.users.index', fn () => User::factory()->create()],
]);

it('still deletes through the icon button', function () {
    $business = Business::factory()->create(['is_claimed' => false]);
    $this->actingAs(actionAdmin())->delete(route('admin.businesses.destroy', $business))->assertRedirect();
    expect(Business::find($business->id))->toBeNull();
});

it('keeps the delete confirmation working when the message has an apostrophe', function () {
    $html = Blade::render(
        '<x-admin.action-button type="delete" action="/x" label="Apagar" :confirm="$msg" />',
        ['msg' => "Apagar a 'Loja'?"]
    );

    expect($html)->toContain('return confirm('.Js::from("Apagar a 'Loja'?").')')
        ->and(html_entity_decode($html, ENT_QUOTES))->not->toContain("confirm('Apagar a 'Loja'?')");
});

it('keeps the text next to the icon on the classified delete button', function () {
    Classified::factory()->create(['title' => 'Bicicleta aro 29']);

    $html = $this->actingAs(actionAdmin())->get(route('admin.classifieds.index'))->getContent();

    expect($html)->toContain('aria-label="Excluir definitivamente Bicicleta aro 29"')
        ->and($html)->toMatch('/<svg[^>]*>.*?<\/svg>\s*Excluir definitivamente\s*<\/button>/s');
});
