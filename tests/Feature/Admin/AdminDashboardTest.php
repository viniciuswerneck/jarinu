<?php

use App\Enums\BusinessCorrectionStatus;
use App\Enums\BusinessReviewStatus;
use App\Enums\ContactMessageStatus;
use App\Enums\UserRole;
use App\Models\Business;
use App\Models\BusinessCorrection;
use App\Models\BusinessReview;
use App\Models\ContactMessage;
use App\Models\User;

it('shows admin dashboard for super admin', function () {
    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);

    $response = $this->actingAs($admin)->get('/admin');

    $response->assertOk();
    $response->assertSee('Painel Administrativo');
    $response->assertSee('Usuários');
    $response->assertSee('Classificados');
    $response->assertSee('id="menu-admin"', false);
    $response->assertSee('aria-controls="menu-admin"', false);
    $response->assertSee('data-sidebar-toggle', false);
});

it('lets the admin collapse the sidebar to icons on desktop', function () {
    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);

    $html = $this->actingAs($admin)->get('/admin')->getContent();

    expect($html)->toContain('data-sidebar-toggle')
        ->and($html)->toContain("localStorage.getItem('admin-sidebar-collapsed')")
        ->and($html)->toContain('title="Usuários"')
        ->and($html)->toContain(":class=\"collapsed ? 'lg:sr-only' : ''\"");
});

function dashboardAdmin(): User
{
    return User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
}

it('shows the pending queue with links to each item', function () {
    $review = BusinessReview::factory()->create(['status' => BusinessReviewStatus::PENDING, 'rating' => 4]);

    $this->actingAs(dashboardAdmin())->get('/admin')
        ->assertSee('Esperando você (1)')
        ->assertSee('Avaliação 4★')
        ->assertSee(route('admin.reviews.index').'#review-'.$review->id, false)
        ->assertDontSee('Áreas de gestão');
});

it('says everything is up to date when nothing is pending', function () {
    $this->actingAs(dashboardAdmin())->get('/admin')->assertSee('Tudo em dia ✓')->assertSee('Nenhuma pendência do público.');
});

it('tells how many more are pending beyond the first ten', function () {
    ContactMessage::factory()->count(13)->create(['status' => ContactMessageStatus::NEW]);
    $this->actingAs(dashboardAdmin())->get('/admin')->assertSee('e mais 3 pendências');
});

it('escapes user text in the queue', function () {
    ContactMessage::factory()->create(['status' => ContactMessageStatus::NEW, 'name' => '<script>x</script>']);
    $this->actingAs(dashboardAdmin())->get('/admin')->assertDontSee('<script>x</script>', false)->assertSee('&lt;script&gt;', false);
});

it('shows portal totals in the footer', function () {
    Business::factory()->count(2)->create();
    $this->actingAs(dashboardAdmin())->get('/admin')->assertSee('Portal em números')->assertSee('Empresas publicadas');
});

it('shows pending counts in the sidebar on any admin page', function () {
    BusinessCorrection::factory()->count(2)->create(['status' => BusinessCorrectionStatus::PENDING]);

    $this->actingAs(dashboardAdmin())->get(route('admin.categories.index'))
        ->assertSee('title="Correções (2 pendentes)"', false)
        ->assertSee('aria-label="2 pendentes"', false)
        ->assertSee('data-pending-dot', false);
});

it('shows no badge when nothing is pending', function () {
    $this->actingAs(dashboardAdmin())->get('/admin')->assertDontSee('pendentes"', false)->assertDontSee('data-pending-dot', false);
});

it('shows how long each item has waited on phones too', function () {
    ContactMessage::factory()->create(['status' => ContactMessageStatus::NEW]);

    $html = $this->actingAs(dashboardAdmin())->get('/admin')->getContent();

    expect($html)->toMatch('/<time [^>]*class="[^"]*"/')
        ->and($html)->not->toMatch('/<time [^>]*class="[^"]*\bhidden\b[^"]*"/');
});
