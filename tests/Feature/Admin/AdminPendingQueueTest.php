<?php

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessCorrectionStatus;
use App\Enums\BusinessReviewStatus;
use App\Enums\ClassifiedStatus;
use App\Enums\ContactMessageStatus;
use App\Enums\UserRole;
use App\Models\Business;
use App\Models\BusinessClaim;
use App\Models\BusinessCorrection;
use App\Models\BusinessReview;
use App\Models\Classified;
use App\Models\ContactMessage;
use App\Models\User;
use App\Support\AdminPendingQueue;

it('counts pending items by type', function () {
    BusinessReview::factory()->count(2)->create(['status' => BusinessReviewStatus::PENDING]);
    BusinessReview::factory()->create(['status' => BusinessReviewStatus::APPROVED]);
    ContactMessage::factory()->create(['status' => ContactMessageStatus::NEW]);

    expect(app(AdminPendingQueue::class)->counts())->toBe([
        'claims' => 0, 'reviews' => 2, 'corrections' => 0, 'contacts' => 1, 'classifieds' => 0,
    ])->and(app(AdminPendingQueue::class)->total())->toBe(3);
});

it('lists pending items oldest first, mixed across types, capped at the limit', function () {
    $this->travelTo(now()->subDays(3));
    $contact = ContactMessage::factory()->create(['status' => ContactMessageStatus::NEW]);
    $this->travelBack();
    BusinessReview::factory()->create(['status' => BusinessReviewStatus::PENDING]);
    ContactMessage::factory()->count(12)->create(['status' => ContactMessageStatus::NEW]);

    $items = app(AdminPendingQueue::class)->items();

    expect($items)->toHaveCount(10)
        ->and($items->first()['type'])->toBe('contacts')
        ->and($items->first()['url'])->toBe(route('admin.contacts.index').'#contact-'.$contact->id);
});

it('builds rows for new-business claims and visitors without an account', function () {
    $business = Business::factory()->create(['name' => 'Doces da Ana']);
    BusinessClaim::factory()->create(['status' => BusinessClaimStatus::PENDING, 'business_id' => $business->id, 'is_new_business' => true, 'responsible_name' => 'Ana']);
    ContactMessage::factory()->create(['status' => ContactMessageStatus::NEW, 'user_id' => null, 'name' => 'Visitante']);

    $titles = app(AdminPendingQueue::class)->items()->pluck('title');

    expect($titles)->toContain('Ana cadastra empresa nova: Doces da Ana')->toContain('Contato de Visitante');
});

function pendingAdmin(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    return $admin;
}

it('anchors each moderation row so the queue can link to it', function (string $route, Closure $make, string $prefix) {
    $item = $make();
    $this->actingAs(pendingAdmin())->get(route($route))->assertSee('id="'.$prefix.'-'.$item->id.'"', false);
})->with([
    ['admin.claims.index', fn () => BusinessClaim::factory()->create(['status' => BusinessClaimStatus::PENDING]), 'claim'],
    ['admin.reviews.index', fn () => BusinessReview::factory()->create(['status' => BusinessReviewStatus::PENDING]), 'review'],
    ['admin.corrections.index', fn () => BusinessCorrection::factory()->create(['status' => BusinessCorrectionStatus::PENDING]), 'correction'],
    ['admin.contacts.index', fn () => ContactMessage::factory()->create(['status' => ContactMessageStatus::NEW]), 'contact'],
    ['admin.classifieds.index', fn () => Classified::factory()->create(['status' => ClassifiedStatus::PENDING]), 'classified'],
]);

it('shows an old pending claim on the first page ahead of newer resolved ones', function () {
    $this->travelTo(now()->subMonth());
    $old = BusinessClaim::factory()->create(['status' => BusinessClaimStatus::PENDING]);
    $this->travelBack();
    BusinessClaim::factory()->count(25)->create(['status' => BusinessClaimStatus::REJECTED]);

    $this->actingAs(pendingAdmin())->get(route('admin.claims.index'))->assertSee('id="claim-'.$old->id.'"', false);
});
