<?php

use App\Enums\UserRole;
use App\Models\User;

it('has an installable web manifest', function () {
    $manifest = json_decode(file_get_contents(public_path('site.webmanifest')), true);

    expect($manifest['id'])->toBe('/')
        ->and($manifest['scope'])->toBe('/')
        ->and($manifest['start_url'])->toBe('/?origem=app')
        ->and($manifest['display'])->toBe('standalone')
        ->and(collect($manifest['icons'])->pluck('sizes')->all())->toContain('192x192', '512x512')
        ->and(collect($manifest['icons'])->where('purpose', 'maskable')->count())->toBe(1)
        ->and(collect($manifest['shortcuts'])->pluck('url')->all())->toBe(['/guia', '/agenda', '/classificados']);

    expect(filesize(public_path('icon-maskable-512.png')))->toBeGreaterThan(1000);
});

it('ships a service worker that never caches private areas', function () {
    $sw = file_get_contents(public_path('sw.js'));

    expect($sw)->toContain('/offline')
        ->and($sw)->toContain("'/admin'")
        ->and($sw)->toContain("'/dashboard'")
        ->and($sw)->toContain("'/profile'")
        ->and($sw)->toContain("request.method !== 'GET'");
});

it('serves the offline page', function () {
    $this->get('/offline')
        ->assertOk()
        ->assertSee('Você está sem internet')
        ->assertSee('Tentar de novo');
});

it('registers the service worker and the install button on public pages only', function () {
    $this->get(route('home'))
        ->assertSee("navigator.serviceWorker.register('/sw.js')", false)
        ->assertSee('data-install-app', false);

    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
    $this->actingAs($admin)->get('/admin')->assertDontSee("serviceWorker.register('/sw.js')", false);
});
