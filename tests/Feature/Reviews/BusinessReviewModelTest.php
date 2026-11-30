<?php

use App\Enums\BusinessReviewStatus;
use App\Models\Business;
use App\Models\BusinessReview;
use Illuminate\Database\QueryException;

it('averages only approved reviews', function () {
    $business = Business::factory()->create();
    BusinessReview::factory()->for($business)->create(['rating' => 5, 'status' => BusinessReviewStatus::APPROVED]);
    BusinessReview::factory()->for($business)->create(['rating' => 3, 'status' => BusinessReviewStatus::APPROVED]);
    BusinessReview::factory()->for($business)->create(['rating' => 1, 'status' => BusinessReviewStatus::PENDING]);

    $business->loadAvg('approvedReviews', 'rating')->loadCount('approvedReviews');

    expect((float) $business->approved_reviews_avg_rating)->toBe(4.0)
        ->and($business->approved_reviews_count)->toBe(2);
});

it('allows one review per user per business', function () {
    $review = BusinessReview::factory()->create();
    BusinessReview::factory()->create(['business_id' => $review->business_id, 'user_id' => $review->user_id]);
})->throws(QueryException::class);
