<?php

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\BusinessReview;
use App\Models\User;
use App\Services\Overture\OverturePlaceImporter;

beforeEach(function () {
    $this->business = Business::factory()->create([
        'status' => BusinessStatus::PUBLISHED,
        'is_claimed' => false,
        'source' => OverturePlaceImporter::SOURCE,
    ]);
});

it('shows the automatic data notice on unclaimed profiles only', function () {
    $this->get(route('guide.show', $this->business))
        ->assertOk()
        ->assertSee('Perfil criado automaticamente a partir de dados públicos da internet')
        ->assertDontSee('Overture Maps');

    $this->business->update(['is_claimed' => true]);

    $this->get(route('guide.show', $this->business))
        ->assertDontSee('Perfil criado automaticamente');
});

it('invites the first review when there are none approved', function () {
    BusinessReview::factory()->create(['business_id' => $this->business->id, 'comment' => 'Comentário pendente']);

    $this->get(route('guide.show', $this->business))
        ->assertSee('Seja o primeiro a avaliar')
        ->assertDontSee('Comentário pendente');
});

it('shows the average and only approved reviews', function () {
    BusinessReview::factory()->approved()->create(['business_id' => $this->business->id, 'rating' => 5, 'comment' => 'Excelente']);
    BusinessReview::factory()->approved()->create(['business_id' => $this->business->id, 'rating' => 4, 'comment' => 'Bom']);
    BusinessReview::factory()->create(['business_id' => $this->business->id, 'rating' => 1, 'comment' => 'Ainda em análise']);

    $this->get(route('guide.show', $this->business))
        ->assertSee('4,5')
        ->assertSee('2 avaliações')
        ->assertSee('Excelente')
        ->assertDontSee('Ainda em análise')
        ->assertDontSee('Seja o primeiro a avaliar');
});

it('escapes review comments', function () {
    BusinessReview::factory()->approved()->create(['business_id' => $this->business->id, 'comment' => '<script>alert(1)</script>']);

    $this->get(route('guide.show', $this->business))
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
});

it('asks guests to sign in to review', function () {
    $this->get(route('guide.show', $this->business))
        ->assertSee('Entrar para avaliar');
});

it('shows the review form to signed in users and the pending state of their review', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('guide.show', $this->business))
        ->assertSee('Enviar avaliação');

    BusinessReview::factory()->create(['business_id' => $this->business->id, 'user_id' => $user->id]);

    $this->actingAs($user)->get(route('guide.show', $this->business))
        ->assertSee('Sua avaliação está em análise');
});

it('shows the data check block', function () {
    $this->get(route('guide.show', $this->business))
        ->assertSee('Estes dados estão corretos?')
        ->assertSee(route('guide.corrections.store', $this->business), false);
});

it('announces each review rating to screen readers', function () {
    BusinessReview::factory()->approved()->create(['business_id' => $this->business->id, 'rating' => 4]);

    $this->get(route('guide.show', $this->business))
        ->assertSee('<span class="sr-only">4 de 5 estrelas</span>', false);
});

it('invites other businesses to register on unclaimed profiles only', function () {
    $this->get(route('guide.show', $this->business))
        ->assertOk()
        ->assertSee('Sua empresa também pode estar aqui')
        ->assertSee(route('businesses.register.create'), false);

    $this->business->update(['is_claimed' => true]);

    $this->get(route('guide.show', $this->business))
        ->assertOk()
        ->assertDontSee('Sua empresa também pode estar aqui');
});
