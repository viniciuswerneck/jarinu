<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');

        if (! is_string($password) || trim($password) === '') {
            throw new \RuntimeException(
                'ADMIN_PASSWORD must be set to a non-empty value before seeding the super admin user.'
            );
        }

        $user = User::query()->updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@portaljarinu.com.br')],
            [
                'name' => env('ADMIN_NAME', 'Administrador'),
                'password' => $password,
            ],
        );

        $user->forceFill(['role' => UserRole::SUPER_ADMIN])->save();
    }
}
