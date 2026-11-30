<?php

use App\Enums\BusinessCorrectionStatus;
use App\Enums\BusinessStatus;
use App\Enums\UserRole;
use App\Models\Business;
use App\Models\BusinessCorrection;
use App\Models\User;
use App\Notifications\NewBusinessCorrection;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    Notification::fake();
    $this->business = Business::factory()->create(['status' => BusinessStatus::PUBLISHED]);
});

it('stores a correction from a guest and notifies admins', function () {
    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);

    $this->post(route('guide.corrections.store', $this->business), [
        'message' => 'O telefone mudou para (11) 4016-0000.',
        'name' => 'Maria',
        'contact' => 'maria@example.com',
    ])
        ->assertRedirect()
        ->assertSessionHas('correction_status', 'Obrigado por avisar! Vamos conferir e corrigir.');

    $correction = BusinessCorrection::query()->sole();
    expect($correction->business_id)->toBe($this->business->id)
        ->and($correction->user_id)->toBeNull()
        ->and($correction->name)->toBe('Maria')
        ->and($correction->contact)->toBe('maria@example.com')
        ->and($correction->ip_address)->toBe('127.0.0.1')
        ->and($correction->status)->toBe(BusinessCorrectionStatus::PENDING);
    Notification::assertSentTo($admin, NewBusinessCorrection::class);
});

it('records the user when signed in', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('guide.corrections.store', $this->business), ['message' => 'Esse comércio fechou no ano passado.'])
        ->assertRedirect();

    $correction = BusinessCorrection::query()->sole();
    expect($correction->user_id)->toBe($user->id)
        ->and($correction->name)->toBeNull()
        ->and($correction->contact)->toBeNull();
});

it('requires a message of at least 10 characters', function () {
    $this->post(route('guide.corrections.store', $this->business), ['message' => 'errado'])
        ->assertSessionHasErrorsIn('correction', 'message');

    expect(BusinessCorrection::query()->count())->toBe(0);
});

it('limits corrections to 5 per hour', function () {
    foreach (range(1, 5) as $i) {
        $this->post(route('guide.corrections.store', $this->business), ['message' => "Endereço errado, versão {$i}."])->assertRedirect();
    }

    $this->post(route('guide.corrections.store', $this->business), ['message' => 'Mais uma correção aqui.'])
        ->assertStatus(429);
});

it('returns 404 for businesses that are not published', function () {
    $draft = Business::factory()->create(['status' => BusinessStatus::DRAFT]);

    $this->post(route('guide.corrections.store', $draft), ['message' => 'Telefone está errado.'])
        ->assertNotFound();
});

it('sends the visitor back to the correction form when validation fails', function () {
    $this->from(route('guide.show', $this->business))
        ->post(route('guide.corrections.store', $this->business), ['message' => 'curto'])
        ->assertRedirect(route('guide.show', $this->business).'#dados-corretos');
});
