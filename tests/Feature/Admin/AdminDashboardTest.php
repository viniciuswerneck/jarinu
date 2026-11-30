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
    $response->assertSee(':aria-expanded="sidebarOpen.toString()"', false);
});
