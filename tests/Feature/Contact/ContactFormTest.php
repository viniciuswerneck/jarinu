<?php

use App\Enums\ContactMessageStatus;
use App\Enums\ContactSubject;
use App\Enums\UserRole;
use App\Models\ContactMessage;
use App\Models\User;
use App\Notifications\NewContactMessage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

function contactData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Ana Lima',
        'email' => 'ana@example.com',
        'subject' => 'sugestao',
        'message' => 'Seria ótimo ter a feira de domingo na agenda.',
    ], $overrides);
}

beforeEach(fn () => Notification::fake());

it('shows the contact form', function () {
    $this->get(route('contact.create'))
        ->assertOk()
        ->assertSee('Fale com a gente')
        ->assertSee('Minha empresa no guia')
        ->assertSee(route('contact.store'), false);
});

it('stores the message and emails admins with reply-to the sender', function () {
    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);

    $this->post(route('contact.store'), contactData())
        ->assertRedirect(route('contact.create'))
        ->assertSessionHas('status', 'Recebemos sua mensagem! Respondemos no e-mail informado.');

    $message = ContactMessage::query()->sole();
    expect($message->name)->toBe('Ana Lima')
        ->and($message->email)->toBe('ana@example.com')
        ->and($message->subject)->toBe(ContactSubject::SUGGESTION)
        ->and($message->status)->toBe(ContactMessageStatus::NEW)
        ->and($message->ip_address)->toBe('127.0.0.1');

    Notification::assertSentTo($admin, NewContactMessage::class, function (NewContactMessage $notification) use ($admin) {
        $mail = $notification->toMail($admin);

        return $mail->replyTo === [['ana@example.com', 'Ana Lima']]
            && $mail->subject === 'Contato: Sugestão — Ana Lima';
    });
});

it('queues the admin email with retries', function () {
    $notification = new NewContactMessage(ContactMessage::factory()->create());

    expect($notification)->toBeInstanceOf(ShouldQueue::class)
        ->and($notification->tries)->toBe(3)
        ->and($notification->deleteWhenMissingModels)->toBeTrue();
});

it('validates the fields', function () {
    $this->post(route('contact.store'), contactData(['email' => 'nao-e-email', 'subject' => 'xyz', 'message' => 'curta', 'name' => '']))
        ->assertSessionHasErrors(['email', 'subject', 'message', 'name']);

    expect(ContactMessage::query()->count())->toBe(0);
});

it('silently drops bots that fill the hidden field', function () {
    $this->post(route('contact.store'), contactData(['website' => 'http://spam.example']))
        ->assertRedirect(route('contact.create'))
        ->assertSessionHas('status');

    expect(ContactMessage::query()->count())->toBe(0);
    Notification::assertNothingSent();
});

it('limits messages to 5 per hour', function () {
    foreach (range(1, 5) as $i) {
        $this->post(route('contact.store'), contactData(['message' => "Mensagem de teste número {$i}."]))->assertRedirect();
    }

    $this->post(route('contact.store'), contactData())->assertStatus(429);
});

it('prefills name and email for signed in users and links the account', function () {
    $user = User::factory()->create(['name' => 'Carlos Dias', 'email' => 'carlos@example.com']);

    $this->actingAs($user)->get(route('contact.create'))
        ->assertSee('value="Carlos Dias"', false)
        ->assertSee('value="carlos@example.com"', false);

    $this->actingAs($user)->post(route('contact.store'), contactData());

    expect(ContactMessage::query()->sole()->user_id)->toBe($user->id);
});

it('shows Contato in the main menu on desktop and mobile', function () {
    $html = $this->get(route('home'))->getContent();

    expect(substr_count($html, 'href="'.route('contact.create').'"'))->toBeGreaterThanOrEqual(3); // desktop, mobile e rodapé
    expect($html)->toContain('>Contato</a>');
});
