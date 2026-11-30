<?php

use App\Enums\UserRole;
use App\Models\BusinessCorrection;
use App\Models\BusinessReview;
use App\Models\User;
use App\Notifications\NewBusinessCorrection;
use App\Notifications\NewBusinessReview;
use App\Support\AdminNotifier;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

it('notifies every admin about a new review', function () {
    $review = BusinessReview::factory()->create();
    Notification::fake();
    $admins = User::factory()->count(2)->create(['role' => UserRole::SUPER_ADMIN]);
    User::factory()->create();

    AdminNotifier::notify(new NewBusinessReview($review));

    Notification::assertSentTo($admins, NewBusinessReview::class);
    Notification::assertCount(2);
});

it('does nothing when there is no admin', function () {
    $correction = BusinessCorrection::factory()->create();
    Notification::fake();

    AdminNotifier::notify(new NewBusinessCorrection($correction));

    Notification::assertNothingSent();
});

it('queues admin notifications', function () {
    expect(new NewBusinessReview(BusinessReview::factory()->create()))->toBeInstanceOf(ShouldQueue::class)
        ->and(new NewBusinessCorrection(BusinessCorrection::factory()->create()))->toBeInstanceOf(ShouldQueue::class);
});

it('builds the review email with the business name', function () {
    $review = BusinessReview::factory()->create(['rating' => 4, 'comment' => 'Atendimento ótimo']);
    $mail = (new NewBusinessReview($review))->toMail(User::factory()->create());

    expect($mail->subject)->toBe("Nova avaliação em {$review->business->name}")
        ->and(implode(' ', $mail->introLines))->toContain('Atendimento ótimo');
});

it('retries failed emails and drops them when the record was deleted', function () {
    foreach ([new NewBusinessReview(BusinessReview::factory()->create()), new NewBusinessCorrection(BusinessCorrection::factory()->create())] as $notification) {
        expect($notification->deleteWhenMissingModels)->toBeTrue()
            ->and($notification->tries)->toBe(3)
            ->and($notification->backoff)->toBe([60, 300]);
    }
});
