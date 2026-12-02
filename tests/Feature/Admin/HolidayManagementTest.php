<?php

use App\Enums\UserRole;
use App\Models\User;

it('allows super admin to create holidays used by opening hours', function () {
    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);

    $this->actingAs($admin)->post(route('admin.holidays.store'), [
        'name' => 'Aniversário de Jarinu',
        'date' => '2026-03-28',
        'is_recurring' => true,
    ])->assertRedirect(route('admin.holidays.index'));

    $this->assertDatabaseHas('holidays', ['name' => 'Aniversário de Jarinu', 'is_recurring' => true]);
});
