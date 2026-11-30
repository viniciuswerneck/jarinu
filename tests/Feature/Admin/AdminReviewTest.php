<?php

use App\Enums\BusinessReviewStatus;
use App\Enums\UserRole;
use App\Models\Business;
use App\Models\BusinessReview;
use App\Models\User;

function reviewModerator(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    return $admin;
}

it('lists pending reviews first and filters by status', function () {
    BusinessReview::factory()->create(['comment' => 'Avaliação pendente aqui']);
    BusinessReview::factory()->approved()->create(['comment' => 'Avaliação já aprovada']);

    $this->actingAs(reviewModerator())->get('/admin/reviews')
        ->assertOk()
        ->assertSee('Avaliação pendente aqui')
        ->assertDontSee('Avaliação já aprovada');

    $this->actingAs(reviewModerator())->get(route('admin.reviews.index', ['status' => 'approved']))
        ->assertSee('Avaliação já aprovada')
        ->assertDontSee('Avaliação pendente aqui');
});

it('approves a pending review and counts it in the average', function () {
    $admin = reviewModerator();
    $review = BusinessReview::factory()->create(['rating' => 5]);

    $this->actingAs($admin)->patch(route('admin.reviews.approve', $review))->assertRedirect();

    $review->refresh();
    expect($review->status)->toBe(BusinessReviewStatus::APPROVED)
        ->and($review->reviewed_by)->toBe($admin->id)
        ->and($review->reviewed_at)->not->toBeNull()
        ->and(Business::find($review->business_id)->approvedReviews()->avg('rating'))->toEqual(5);
});

it('rejects an approved review and removes it from the average', function () {
    $review = BusinessReview::factory()->approved()->create();

    $this->actingAs(reviewModerator())->patch(route('admin.reviews.reject', $review))->assertRedirect();

    expect($review->fresh()->status)->toBe(BusinessReviewStatus::REJECTED)
        ->and(Business::find($review->business_id)->approvedReviews()->count())->toBe(0);
});

it('only approves pending reviews', function () {
    $review = BusinessReview::factory()->create(['status' => BusinessReviewStatus::REJECTED]);

    $this->actingAs(reviewModerator())->patch(route('admin.reviews.approve', $review))
        ->assertSessionHas('error');

    expect($review->fresh()->status)->toBe(BusinessReviewStatus::REJECTED);
});

it('forbids non admins', function () {
    $review = BusinessReview::factory()->create();

    $this->actingAs(User::factory()->create())->get('/admin/reviews')->assertForbidden();
    $this->actingAs(User::factory()->create())->patch("/admin/reviews/{$review->id}/approve")->assertForbidden();
});
