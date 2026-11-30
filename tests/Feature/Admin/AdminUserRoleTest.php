<?php

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Support\Facades\Hash;

it('identifies super admin users', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    $user = User::factory()->create();
    $user->forceFill(['role' => UserRole::USER])->save();

    expect($admin->isAdmin())->toBeTrue();
    expect($user->isAdmin())->toBeFalse();
});

it('seeds a super admin idempotently from environment', function () {
    putenv('ADMIN_NAME=Administrador');
    putenv('ADMIN_EMAIL=admin@portaljarinu.com.br');
    putenv('ADMIN_PASSWORD=secret-password');
    $_ENV['ADMIN_NAME'] = 'Administrador';
    $_ENV['ADMIN_EMAIL'] = 'admin@portaljarinu.com.br';
    $_ENV['ADMIN_PASSWORD'] = 'secret-password';
    $_SERVER['ADMIN_NAME'] = 'Administrador';
    $_SERVER['ADMIN_EMAIL'] = 'admin@portaljarinu.com.br';
    $_SERVER['ADMIN_PASSWORD'] = 'secret-password';

    try {
        $this->seed(AdminUserSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $admin = User::query()->where('email', 'admin@portaljarinu.com.br')->firstOrFail();

        expect($admin->name)->toBe('Administrador');
        expect($admin->role)->toBe(UserRole::SUPER_ADMIN);
        expect($admin->isAdmin())->toBeTrue();
        expect(Hash::check('secret-password', $admin->password))->toBeTrue();
        expect(User::query()->where('email', 'admin@portaljarinu.com.br')->count())->toBe(1);
    } finally {
        putenv('ADMIN_NAME');
        putenv('ADMIN_EMAIL');
        putenv('ADMIN_PASSWORD');
        unset($_ENV['ADMIN_NAME'], $_ENV['ADMIN_EMAIL'], $_ENV['ADMIN_PASSWORD']);
        unset($_SERVER['ADMIN_NAME'], $_SERVER['ADMIN_EMAIL'], $_SERVER['ADMIN_PASSWORD']);
    }
});

it('fails when ADMIN_PASSWORD is missing', function () {
    putenv('ADMIN_NAME=Administrador');
    putenv('ADMIN_EMAIL=admin@portaljarinu.com.br');
    putenv('ADMIN_PASSWORD');
    $_ENV['ADMIN_NAME'] = 'Administrador';
    $_ENV['ADMIN_EMAIL'] = 'admin@portaljarinu.com.br';
    unset($_ENV['ADMIN_PASSWORD']);
    $_SERVER['ADMIN_NAME'] = 'Administrador';
    $_SERVER['ADMIN_EMAIL'] = 'admin@portaljarinu.com.br';
    unset($_SERVER['ADMIN_PASSWORD']);

    try {
        expect(fn () => $this->seed(AdminUserSeeder::class))
            ->toThrow(RuntimeException::class, 'ADMIN_PASSWORD must be set to a non-empty value before seeding the super admin user.');
    } finally {
        putenv('ADMIN_NAME');
        putenv('ADMIN_EMAIL');
        putenv('ADMIN_PASSWORD');
        unset($_ENV['ADMIN_NAME'], $_ENV['ADMIN_EMAIL'], $_ENV['ADMIN_PASSWORD']);
        unset($_SERVER['ADMIN_NAME'], $_SERVER['ADMIN_EMAIL'], $_SERVER['ADMIN_PASSWORD']);
    }
});

it('fails when ADMIN_PASSWORD is empty', function () {
    putenv('ADMIN_NAME=Administrador');
    putenv('ADMIN_EMAIL=admin@portaljarinu.com.br');
    putenv('ADMIN_PASSWORD=');
    $_ENV['ADMIN_NAME'] = 'Administrador';
    $_ENV['ADMIN_EMAIL'] = 'admin@portaljarinu.com.br';
    $_ENV['ADMIN_PASSWORD'] = '';
    $_SERVER['ADMIN_NAME'] = 'Administrador';
    $_SERVER['ADMIN_EMAIL'] = 'admin@portaljarinu.com.br';
    $_SERVER['ADMIN_PASSWORD'] = '';

    try {
        expect(fn () => $this->seed(AdminUserSeeder::class))
            ->toThrow(RuntimeException::class, 'ADMIN_PASSWORD must be set to a non-empty value before seeding the super admin user.');
    } finally {
        putenv('ADMIN_NAME');
        putenv('ADMIN_EMAIL');
        putenv('ADMIN_PASSWORD');
        unset($_ENV['ADMIN_NAME'], $_ENV['ADMIN_EMAIL'], $_ENV['ADMIN_PASSWORD']);
        unset($_SERVER['ADMIN_NAME'], $_SERVER['ADMIN_EMAIL'], $_SERVER['ADMIN_PASSWORD']);
    }
});
