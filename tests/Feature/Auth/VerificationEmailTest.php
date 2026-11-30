<?php

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;

function signupData(): array
{
    return [
        'name' => 'Maria Souza',
        'email' => 'maria@example.com',
        'password' => 'senha-forte-123',
        'password_confirmation' => 'senha-forte-123',
    ];
}

it('sends the verification email on signup and shows the confirmation screen', function () {
    Notification::fake();

    $this->post(route('register'), signupData())
        ->assertRedirect(route('verification.notice'));

    Notification::assertSentTo(User::query()->where('email', 'maria@example.com')->sole(), VerifyEmail::class);
});

it('writes the verification email in portuguese', function () {
    $user = User::factory()->unverified()->create();
    $mail = (new VerifyEmail)->toMail($user);

    expect($mail->subject)->toBe('Confirme seu e-mail no Tem em Jarinu')
        ->and($mail->actionText)->toBe('Confirmar e-mail')
        ->and($mail->actionUrl)->toContain('/verify-email/'.$user->id.'/');
});

it('shows the email address and the resend button on the confirmation screen', function () {
    $user = User::factory()->unverified()->create(['email' => 'joao@example.com']);

    $this->actingAs($user)->get(route('verification.notice'))
        ->assertOk()
        ->assertSee('joao@example.com')
        ->assertSee('Reenviar e-mail')
        ->assertSee('spam');
});

it('creates the account even when the email server is down', function () {
    Notification::shouldReceive('send')->andThrow(new RuntimeException('SMTP down'));
    Notification::shouldReceive('sendNow')->andThrow(new RuntimeException('SMTP down'));

    $this->post(route('register'), signupData())
        ->assertRedirect(route('verification.notice'))
        ->assertSessionHas('status', 'verification-send-failed');

    $this->assertDatabaseHas('users', ['email' => 'maria@example.com']);
});

it('tells the user when a resend fails instead of erroring', function () {
    $user = User::factory()->unverified()->create();
    Notification::shouldReceive('send')->andThrow(new RuntimeException('SMTP down'));
    Notification::shouldReceive('sendNow')->andThrow(new RuntimeException('SMTP down'));

    $this->actingAs($user)->from(route('verification.notice'))
        ->post(route('verification.send'))
        ->assertRedirect(route('verification.notice'))
        ->assertSessionHas('status', 'verification-send-failed');
});

it('explains the failure on the confirmation screen', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)->withSession(['status' => 'verification-send-failed'])
        ->get(route('verification.notice'))
        ->assertSee('Não conseguimos enviar o e-mail agora');
});
