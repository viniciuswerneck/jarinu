<?php

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessReviewStatus;
use App\Enums\ContactMessageStatus;
use App\Models\Business;
use App\Models\BusinessClaim;
use App\Models\BusinessReview;
use App\Models\ContactMessage;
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
