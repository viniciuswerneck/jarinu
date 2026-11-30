<?php

use App\Enums\UserRole;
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
