<?php

use App\Enums\UserRole;
use App\Models\User;

it('links the favicon set on public, guest and admin pages', function (string $url, bool $asAdmin) {
    if ($asAdmin) {
        $this->actingAs(User::factory()->create(['role' => UserRole::SUPER_ADMIN]));
    }

    $this->get($url)
        ->assertOk()
        ->assertSee('<link rel="icon" href="/favicon.ico" sizes="32x32">', false)
        ->assertSee('<link rel="icon" href="/favicon.svg" type="image/svg+xml">', false)
        ->assertSee('<link rel="apple-touch-icon" href="/apple-touch-icon.png">', false)
        ->assertSee('<link rel="manifest" href="/site.webmanifest">', false)
        ->assertSee('<meta name="theme-color" content="#1f7a4d">', false);
})->with([
    'home' => ['/', false],
    'login' => ['/login', false],
    'admin' => ['/admin', true],
]);

it('ships the favicon files', function (string $file) {
    expect(filesize(public_path($file)))->toBeGreaterThan(100);
})->with(['favicon.ico', 'favicon.svg', 'apple-touch-icon.png', 'icon-192.png', 'icon-512.png', 'site.webmanifest']);
