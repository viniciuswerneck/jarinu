<?php

use App\Enums\UserRole;
use App\Models\User;

it('does not load analytics when no id is configured', function () {
    config(['services.google_analytics.id' => null]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('googletagmanager.com', false)
        ->assertDontSee('data-cookie-consent', false);
});

it('loads GA4 with consent denied by default and shows the consent banner', function () {
    config(['services.google_analytics.id' => 'G-ABC123XYZ']);

    $this->get(route('home'))
        ->assertSee('https://www.googletagmanager.com/gtag/js?id=G-ABC123XYZ', false)
        ->assertSee("'analytics_storage': 'denied'", false)
        ->assertSee('data-cookie-consent', false)
        ->assertSee('Aceitar')
        ->assertSee('Recusar')
        ->assertSee('Preferências de cookies');
});

it('ignores an invalid analytics id', function () {
    config(['services.google_analytics.id' => '"><script>alert(1)</script>']);

    $this->get(route('home'))
        ->assertDontSee('googletagmanager.com', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

it('never loads analytics in the admin area', function () {
    config(['services.google_analytics.id' => 'G-ABC123XYZ']);
    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);

    $this->actingAs($admin)->get('/admin')->assertDontSee('googletagmanager.com', false);
});
