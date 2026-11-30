<?php

use App\Enums\BusinessCorrectionStatus;
use App\Enums\UserRole;
use App\Models\BusinessCorrection;
use App\Models\BusinessReview;
use App\Models\User;

function correctionModerator(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    return $admin;
}

it('lists open corrections with message and contact', function () {
    BusinessCorrection::factory()->create(['message' => 'O telefone mudou faz tempo', 'name' => 'Joana', 'contact' => 'joana@example.com']);
    BusinessCorrection::factory()->create(['message' => 'Correção já resolvida', 'status' => BusinessCorrectionStatus::RESOLVED]);

    $this->actingAs(correctionModerator())->get('/admin/corrections')
        ->assertOk()
        ->assertSee('O telefone mudou faz tempo')
        ->assertSee('Joana')
        ->assertSee('joana@example.com')
        ->assertDontSee('Correção já resolvida');

    $this->actingAs(correctionModerator())->get(route('admin.corrections.index', ['status' => 'resolved']))
        ->assertSee('Correção já resolvida');
});

it('marks a correction as resolved', function () {
    $admin = correctionModerator();
    $correction = BusinessCorrection::factory()->create();

    $this->actingAs($admin)->patch(route('admin.corrections.resolve', $correction))->assertRedirect();

    $correction->refresh();
    expect($correction->status)->toBe(BusinessCorrectionStatus::RESOLVED)
        ->and($correction->resolved_by)->toBe($admin->id)
        ->and($correction->resolved_at)->not->toBeNull();
});

it('forbids non admins', function () {
    $correction = BusinessCorrection::factory()->create();

    $this->actingAs(User::factory()->create())->get('/admin/corrections')->assertForbidden();
    $this->actingAs(User::factory()->create())->patch("/admin/corrections/{$correction->id}/resolve")->assertForbidden();
});

it('shows pending reviews and open corrections on the dashboard and menu', function () {
    BusinessReview::factory()->count(3)->create();
    BusinessCorrection::factory()->count(2)->create();

    $this->actingAs(correctionModerator())->get('/admin')
        ->assertOk()
        ->assertSee('Esperando você (5)')
        ->assertSeeInOrder(['Avaliações', '3'])
        ->assertSeeInOrder(['Correções', '2'])
        ->assertSee(route('admin.reviews.index'), false)
        ->assertSee(route('admin.corrections.index'), false);
});
