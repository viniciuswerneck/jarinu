<?php

use App\Enums\UserRole;
use App\Models\User;

it('redirects guests from admin dashboard', function () {
    $this->get('/admin')->assertRedirect('/login');
});

it('forbids non-admin users from admin dashboard', function () {
    $user = User::factory()->create();
    $user->forceFill(['role' => UserRole::USER])->save();

    $this->actingAs($user)->get('/admin')->assertForbidden();
});

it('allows super admin to access admin dashboard', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    $this->actingAs($admin)->get('/admin')->assertOk();
});
