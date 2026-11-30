<?php

use App\Enums\UserRole;
use App\Models\Page;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function pageAdmin(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    return $admin;
}

it('lets an admin create a history page with a generated slug and cover', function () {
    Storage::fake('public');

    $this->actingAs(pageAdmin())->post(route('admin.pages.store'), [
        'section' => Page::SECTION_HISTORY,
        'title' => 'Origem do município',
        'summary' => 'Como tudo começou.',
        'body' => "## Primeiros moradores\n\nTexto **importante**.",
        'is_published' => '1',
        'cover' => UploadedFile::fake()->image('capa.jpg'),
    ])->assertRedirect(route('admin.pages.index', ['secao' => Page::SECTION_HISTORY]));

    $page = Page::query()->firstOrFail();
    expect($page->slug)->toBe('origem-do-municipio');
    Storage::disk('public')->assertExists($page->cover_image_path);

    $this->get(route('history.index'))->assertOk()->assertSee('Origem do município')->assertSee('Como tudo começou.');
    $this->get(route('history.show', $page))
        ->assertOk()
        ->assertSee('<h2>Primeiros moradores</h2>', false)
        ->assertSee('<strong>importante</strong>', false);
});

it('strips raw html and unsafe links from page content', function () {
    $page = Page::factory()->create([
        'body' => "<script>alert('x')</script>\n\n<img src=x onerror=alert(1)>\n\n[clique](javascript:alert(1))",
    ]);

    $response = $this->get(route('history.show', $page))->assertOk();

    $response->assertDontSee("<script>alert('x')</script>", false);
    $response->assertDontSee('onerror=alert(1)', false);
    $response->assertDontSee('href="javascript:', false);
});

it('serves institutional pages under their own path and lists them in the footer', function () {
    $terms = Page::factory()->institutional()->create(['title' => 'Termos de uso', 'slug' => 'termos-de-uso']);
    Page::factory()->institutional()->draft()->create(['title' => 'Página secreta']);

    $this->get(route('pages.show', 'termos-de-uso'))->assertOk()->assertSee('Termos de uso');
    $this->get(route('history.show', 'termos-de-uso'))->assertNotFound();

    $this->get(route('home'))
        ->assertSee(route('pages.show', $terms), false)
        ->assertDontSee('Página secreta');
});

it('hides draft pages from visitors and shows them to admins', function () {
    $page = Page::factory()->draft()->create(['title' => 'Rascunho da história']);

    $this->get(route('history.index'))->assertDontSee('Rascunho da história');
    $this->get(route('history.show', $page))->assertNotFound();
    $this->actingAs(pageAdmin())->get(route('history.show', $page))->assertOk()->assertSee('Só administradores veem');
});

it('orders history pages by position', function () {
    Page::factory()->create(['title' => 'Segunda página', 'position' => 2]);
    Page::factory()->create(['title' => 'Primeira página', 'position' => 1]);

    $this->get(route('history.index'))->assertSeeInOrder(['Primeira página', 'Segunda página']);
});

it('requires unique slugs across sections', function () {
    Page::factory()->institutional()->create(['slug' => 'sobre']);

    $this->actingAs(pageAdmin())->post(route('admin.pages.store'), [
        'section' => Page::SECTION_HISTORY,
        'title' => 'Sobre',
        'body' => 'Conteúdo',
    ])->assertSessionHasErrors('slug');
});

it('updates a page keeping its own slug valid and records the editor', function () {
    $admin = pageAdmin();
    $page = Page::factory()->create(['slug' => 'marcos-historicos']);

    $this->actingAs($admin)->put(route('admin.pages.update', $page), [
        'section' => Page::SECTION_HISTORY,
        'title' => 'Marcos históricos',
        'slug' => 'marcos-historicos',
        'body' => 'Novo conteúdo',
    ])->assertRedirect(route('admin.pages.edit', $page));

    $page->refresh();
    expect($page->body)->toBe('Novo conteúdo');
    expect($page->updated_by)->toBe($admin->id);
    expect($page->is_published)->toBeFalse();
});

it('deletes a page and its cover', function () {
    Storage::fake('public');
    Storage::disk('public')->put('pages/1/capa.jpg', 'img');
    $page = Page::factory()->create(['cover_image_path' => 'pages/1/capa.jpg']);

    $this->actingAs(pageAdmin())->delete(route('admin.pages.destroy', $page))->assertRedirect();

    $this->assertModelMissing($page);
    Storage::disk('public')->assertMissing('pages/1/capa.jpg');
});

it('forbids regular users from managing pages', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('admin.pages.index'))->assertForbidden();
    $this->actingAs($user)->post(route('admin.pages.store'), [
        'section' => Page::SECTION_HISTORY,
        'title' => 'Invasão',
        'body' => 'x',
    ])->assertForbidden();

    expect(Page::query()->count())->toBe(0);
});
