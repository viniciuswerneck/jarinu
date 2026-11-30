<?php

use App\Enums\ContactMessageStatus;
use App\Enums\UserRole;
use App\Models\ContactMessage;
use App\Models\User;

function contactModerator(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    return $admin;
}

it('lists new messages with sender and reply link', function () {
    ContactMessage::factory()->create(['name' => 'Ana Lima', 'email' => 'ana@example.com', 'message' => 'Mensagem nova aqui']);
    ContactMessage::factory()->create(['message' => 'Mensagem respondida', 'status' => ContactMessageStatus::ANSWERED]);

    $this->actingAs(contactModerator())->get('/admin/contatos')
        ->assertOk()
        ->assertSee('Ana Lima')
        ->assertSee('Mensagem nova aqui')
        ->assertSee('mailto:ana@example.com', false)
        ->assertDontSee('Mensagem respondida');

    $this->actingAs(contactModerator())->get(route('admin.contacts.index', ['status' => 'answered']))
        ->assertSee('Mensagem respondida');
});

it('escapes message content', function () {
    ContactMessage::factory()->create(['message' => '<script>alert(1)</script> veja']);

    $this->actingAs(contactModerator())->get('/admin/contatos')
        ->assertDontSee('<script>alert(1)</script>', false);
});

it('marks a message as answered', function () {
    $admin = contactModerator();
    $message = ContactMessage::factory()->create();

    $this->actingAs($admin)->patch(route('admin.contacts.answer', $message))->assertRedirect();

    $message->refresh();
    expect($message->status)->toBe(ContactMessageStatus::ANSWERED)
        ->and($message->answered_by)->toBe($admin->id)
        ->and($message->answered_at)->not->toBeNull();
});

it('forbids non admins', function () {
    $message = ContactMessage::factory()->create();

    $this->actingAs(User::factory()->create())->get('/admin/contatos')->assertForbidden();
    $this->actingAs(User::factory()->create())->patch("/admin/contatos/{$message->id}/respondida")->assertForbidden();
});

it('shows new messages on the dashboard and in the menu', function () {
    ContactMessage::factory()->count(2)->create();

    $this->actingAs(contactModerator())->get('/admin')
        ->assertSee('Contatos novos')
        ->assertSee(route('admin.contacts.index'), false);
});

it('links the contact page from the footer', function () {
    $this->get(route('home'))->assertSee(route('contact.create'), false);
});
