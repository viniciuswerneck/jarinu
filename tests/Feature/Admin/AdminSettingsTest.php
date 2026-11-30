<?php

use App\Enums\UserRole;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\NewContactMessage;
use Illuminate\Support\Facades\Notification;

function settingsAdmin(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    return $admin;
}

function validSettings(array $overrides = []): array
{
    return array_merge([
        'contact_email' => 'contato@example.com',
        'google_analytics_id' => 'G-ABC12345',
        'instagram_url' => 'https://instagram.com/tememjarinu',
        'facebook_url' => '',
        'whatsapp' => '(11) 99999-0000',
        'announcement_enabled' => '1',
        'announcement_text' => 'Site em fase de testes',
    ], $overrides);
}

it('shows the settings form', function () {
    $this->actingAs(settingsAdmin())->get(route('admin.settings.edit'))
        ->assertOk()
        ->assertSee('E-mail que recebe o contato')
        ->assertSee('Google Analytics')
        ->assertSee('Aviso no topo do site');
});

it('saves settings and uses them over the env values', function () {
    config(['mail.contact_address' => 'env@example.com', 'services.google_analytics.id' => null]);

    $this->actingAs(settingsAdmin())->put(route('admin.settings.update'), validSettings())
        ->assertRedirect(route('admin.settings.edit'))
        ->assertSessionHas('status', 'Configurações salvas.');

    expect(Setting::get('contact_email'))->toBe('contato@example.com');

    $this->get(route('home'))
        ->assertSee('Site em fase de testes')
        ->assertSee('googletagmanager.com/gtag/js?id=G-ABC12345', false)
        ->assertSee('https://instagram.com/tememjarinu', false)
        ->assertSee('https://wa.me/5511999990000', false);

    Notification::fake();
    $this->post(route('contact.store'), ['name' => 'Ana', 'email' => 'ana@example.com', 'subject' => 'duvida', 'message' => 'Uma dúvida qualquer aqui.']);
    Notification::assertSentOnDemand(NewContactMessage::class, fn ($n, $c, $notifiable) => $notifiable->routes['mail'] === 'contato@example.com');
});

it('falls back to env values when a setting is blank', function () {
    config(['mail.contact_address' => 'env@example.com']);
    Setting::put('contact_email', null);

    Notification::fake();
    $this->post(route('contact.store'), ['name' => 'Ana', 'email' => 'ana@example.com', 'subject' => 'duvida', 'message' => 'Uma dúvida qualquer aqui.']);
    Notification::assertSentOnDemand(NewContactMessage::class, fn ($n, $c, $notifiable) => $notifiable->routes['mail'] === 'env@example.com');
});

it('hides the announcement when disabled', function () {
    $this->actingAs(settingsAdmin())->put(route('admin.settings.update'), validSettings(['announcement_enabled' => '0']));

    $this->get(route('home'))->assertDontSee('Site em fase de testes');
});

it('validates the settings', function () {
    $this->actingAs(settingsAdmin())->put(route('admin.settings.update'), validSettings([
        'contact_email' => 'nao-e-email',
        'google_analytics_id' => 'UA-123',
        'instagram_url' => 'javascript:alert(1)',
        'announcement_text' => str_repeat('a', 161),
    ]))->assertSessionHasErrors(['contact_email', 'google_analytics_id', 'instagram_url', 'announcement_text']);
});

it('forbids non admins and shows Configurações as a real menu item', function () {
    $this->actingAs(User::factory()->create())->get('/admin/configuracoes')->assertForbidden();
    $this->actingAs(settingsAdmin())->get('/admin')->assertSee(route('admin.settings.edit'), false);
});
