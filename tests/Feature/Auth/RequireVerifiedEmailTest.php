<?php

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\BusinessReview;
use App\Models\Classified;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    $this->business = Business::factory()->create(['status' => BusinessStatus::PUBLISHED, 'is_claimed' => false]);
    $this->unverified = User::factory()->unverified()->create();
});

it('sends unverified users to the confirmation screen on publishing pages', function (string $route) {
    $url = match ($route) {
        'guide.claim.create' => route($route, $this->business),
        default => route($route),
    };

    $this->actingAs($this->unverified)->get($url)->assertRedirect(route('verification.notice'));
})->with([
    'businesses.register.create',
    'guide.claim.create',
    'dashboard.classifieds.index',
    'dashboard.classifieds.create',
    'dashboard.businesses.index',
    'dashboard',
]);

it('does not store reviews or classifieds from unverified users', function () {
    $this->actingAs($this->unverified)
        ->post(route('guide.reviews.store', $this->business), ['rating' => 5])
        ->assertRedirect(route('verification.notice'));

    $this->actingAs($this->unverified)
        ->post(route('dashboard.classifieds.store'), ['title' => 'Bicicleta aro 29'])
        ->assertRedirect(route('verification.notice'));

    expect(BusinessReview::query()->count())->toBe(0)
        ->and(Classified::query()->count())->toBe(0);
});

it('keeps the profile open so a mistyped email can be fixed', function () {
    $this->actingAs($this->unverified)->get(route('profile.edit'))->assertOk();
});

it('lets verified users publish', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('dashboard.classifieds.create'))
        ->assertOk();
});

it('asks unverified users to confirm their email before reviewing', function () {
    $this->actingAs($this->unverified)
        ->get(route('guide.show', $this->business))
        ->assertSee('Confirme seu e-mail para avaliar')
        ->assertDontSee('Enviar avaliação');
});

it('requires verification again after changing the email', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch(route('profile.update'), ['name' => $user->name, 'email' => 'novo@example.com'])
        ->assertSessionHasNoErrors();

    expect($user->fresh()->email_verified_at)->toBeNull();
    Notification::assertSentTo($user, VerifyEmail::class);
});
