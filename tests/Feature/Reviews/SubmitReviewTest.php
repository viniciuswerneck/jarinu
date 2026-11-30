<?php

use App\Enums\BusinessReviewStatus;
use App\Enums\BusinessStatus;
use App\Enums\UserRole;
use App\Models\Business;
use App\Models\BusinessReview;
use App\Models\User;
use App\Notifications\NewBusinessReview;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    Notification::fake();
    $this->business = Business::factory()->create(['status' => BusinessStatus::PUBLISHED]);
});

it('stores a pending review and notifies admins', function () {
    $admin = User::factory()->create(['role' => UserRole::SUPER_ADMIN]);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('guide.reviews.store', $this->business), ['rating' => 5, 'comment' => 'Muito bom atendimento'])
        ->assertRedirect()
        ->assertSessionHas('review_status', 'Obrigado! Sua avaliação foi enviada e aparece depois de aprovada.');

    $this->assertDatabaseHas('business_reviews', [
        'business_id' => $this->business->id,
        'user_id' => $user->id,
        'rating' => 5,
        'comment' => 'Muito bom atendimento',
        'status' => BusinessReviewStatus::PENDING->value,
    ]);
    Notification::assertSentTo($admin, NewBusinessReview::class);
});

it('requires login to review', function () {
    $this->post(route('guide.reviews.store', $this->business), ['rating' => 5])
        ->assertRedirect(route('login'));

    expect(BusinessReview::query()->count())->toBe(0);
});

it('updates the existing review and sends it back to moderation', function () {
    $user = User::factory()->create();
    BusinessReview::factory()->approved()->create(['business_id' => $this->business->id, 'user_id' => $user->id, 'rating' => 2]);

    $this->actingAs($user)
        ->post(route('guide.reviews.store', $this->business), ['rating' => 4, 'comment' => null])
        ->assertRedirect();

    $review = BusinessReview::query()->sole();
    expect($review->rating)->toBe(4)
        ->and($review->status)->toBe(BusinessReviewStatus::PENDING)
        ->and($review->reviewed_at)->toBeNull()
        ->and($this->business->approvedReviews()->count())->toBe(0);
});

it('validates the rating between 1 and 5', function (int $rating) {
    $this->actingAs(User::factory()->create())
        ->post(route('guide.reviews.store', $this->business), ['rating' => $rating])
        ->assertSessionHasErrors('rating');
})->with([0, 6]);

it('limits the comment to 1000 characters', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('guide.reviews.store', $this->business), ['rating' => 3, 'comment' => str_repeat('a', 1001)])
        ->assertSessionHasErrors('comment');
});

it('returns 404 for businesses that are not published', function () {
    $draft = Business::factory()->create(['status' => BusinessStatus::DRAFT]);

    $this->actingAs(User::factory()->create())
        ->post(route('guide.reviews.store', $draft), ['rating' => 5])
        ->assertNotFound();
});

it('sends the user back to the review form when validation fails', function () {
    $this->actingAs(User::factory()->create())
        ->from(route('guide.show', $this->business))
        ->post(route('guide.reviews.store', $this->business), ['rating' => 9])
        ->assertRedirect(route('guide.show', $this->business).'#avaliacoes');
});
