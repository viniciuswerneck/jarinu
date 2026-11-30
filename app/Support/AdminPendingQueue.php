<?php

namespace App\Support;

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessCorrectionStatus;
use App\Enums\BusinessReviewStatus;
use App\Enums\ClassifiedStatus;
use App\Enums\ContactMessageStatus;
use App\Models\BusinessClaim;
use App\Models\BusinessCorrection;
use App\Models\BusinessReview;
use App\Models\Classified;
use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * O que o público mandou e está esperando um administrador.
 * Registrado como "scoped": painel e menu lateral dividem as mesmas contagens na requisição.
 */
class AdminPendingQueue
{
    /** @var array<string, int>|null */
    private ?array $counts = null;

    /**
     * @return array{claims: int, reviews: int, corrections: int, contacts: int, classifieds: int}
     */
    public function counts(): array
    {
        return $this->counts ??= [
            'claims' => $this->pendingClaims()->count(),
            'reviews' => $this->pendingReviews()->count(),
            'corrections' => $this->pendingCorrections()->count(),
            'contacts' => $this->newContacts()->count(),
            'classifieds' => $this->pendingClassifieds()->count(),
        ];
    }

    public function total(): int
    {
        return array_sum($this->counts());
    }

    /**
     * @return Collection<int, array{type: string, title: string, detail: ?string, waiting_since: \Illuminate\Support\Carbon, url: string}>
     */
    public function items(int $limit = 10): Collection
    {
        $claims = $this->pendingClaims()->with('business')->oldest()->limit($limit)->get()
            ->map(fn (BusinessClaim $claim) => $this->item(
                'claims',
                $claim->is_new_business
                    ? "{$claim->responsible_name} cadastra empresa nova: {$claim->business?->name}"
                    : "{$claim->responsible_name} reivindica {$claim->business?->name}",
                null,
                $claim->created_at,
                route('admin.claims.index').'#claim-'.$claim->id,
            ));

        $reviews = $this->pendingReviews()->with(['business', 'user'])->oldest('updated_at')->limit($limit)->get()
            ->map(fn (BusinessReview $review) => $this->item(
                'reviews',
                "Avaliação {$review->rating}★ de {$review->user?->name} — {$review->business?->name}",
                $review->comment ? Str::limit($review->comment, 60) : null,
                $review->updated_at,
                route('admin.reviews.index').'#review-'.$review->id,
            ));

        $corrections = $this->pendingCorrections()->with('business')->oldest()->limit($limit)->get()
            ->map(fn (BusinessCorrection $correction) => $this->item(
                'corrections',
                "Correção em {$correction->business?->name}",
                Str::limit((string) $correction->message, 60),
                $correction->created_at,
                route('admin.corrections.index').'#correction-'.$correction->id,
            ));

        $contacts = $this->newContacts()->oldest()->limit($limit)->get()
            ->map(fn (ContactMessage $message) => $this->item(
                'contacts',
                "Contato de {$message->name}",
                Str::limit((string) $message->message, 60),
                $message->created_at,
                route('admin.contacts.index').'#contact-'.$message->id,
            ));

        $classifieds = $this->pendingClassifieds()->with('user')->oldest('updated_at')->limit($limit)->get()
            ->map(fn (Classified $classified) => $this->item(
                'classifieds',
                "Classificado: {$classified->title}",
                $classified->user?->name,
                $classified->updated_at,
                route('admin.classifieds.index').'#classified-'.$classified->id,
            ));

        return collect()
            ->concat($claims)->concat($reviews)->concat($corrections)->concat($contacts)->concat($classifieds)
            ->sortBy(fn (array $item) => $item['waiting_since']->getTimestamp())
            ->take($limit)
            ->values();
    }

    /**
     * @return array{type: string, title: string, detail: ?string, waiting_since: \Illuminate\Support\Carbon, url: string}
     */
    private function item(string $type, string $title, ?string $detail, $waitingSince, string $url): array
    {
        return ['type' => $type, 'title' => $title, 'detail' => $detail, 'waiting_since' => $waitingSince, 'url' => $url];
    }

    private function pendingClaims(): Builder
    {
        return BusinessClaim::query()->where('status', BusinessClaimStatus::PENDING);
    }

    private function pendingReviews(): Builder
    {
        return BusinessReview::query()->where('status', BusinessReviewStatus::PENDING);
    }

    private function pendingCorrections(): Builder
    {
        return BusinessCorrection::query()->where('status', BusinessCorrectionStatus::PENDING);
    }

    private function newContacts(): Builder
    {
        return ContactMessage::query()->where('status', ContactMessageStatus::NEW);
    }

    private function pendingClassifieds(): Builder
    {
        return Classified::query()->where('status', ClassifiedStatus::PENDING);
    }
}
