<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BusinessReviewStatus;
use App\Http\Controllers\Controller;
use App\Models\BusinessReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BusinessReviewController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::enum(BusinessReviewStatus::class)],
        ]);
        $status = BusinessReviewStatus::tryFrom($filters['status'] ?? '') ?? BusinessReviewStatus::PENDING;

        $reviews = BusinessReview::query()
            ->with(['business:id,name,slug', 'user:id,name,email', 'reviewer:id,name'])
            ->where('status', $status)
            ->when($status === BusinessReviewStatus::PENDING, fn ($query) => $query->oldest('updated_at'), fn ($query) => $query->latest('updated_at'))
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'status' => $status,
            'counts' => BusinessReview::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function approve(Request $request, BusinessReview $review): RedirectResponse
    {
        if ($review->status !== BusinessReviewStatus::PENDING) {
            return back()->with('error', 'Só avaliações em análise podem ser aprovadas.');
        }

        $review->update([
            'status' => BusinessReviewStatus::APPROVED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('status', "Avaliação de {$review->business->name} aprovada.");
    }

    public function reject(Request $request, BusinessReview $review): RedirectResponse
    {
        if ($review->status === BusinessReviewStatus::REJECTED) {
            return back()->with('error', 'Esta avaliação já foi recusada.');
        }

        $review->update([
            'status' => BusinessReviewStatus::REJECTED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('status', "Avaliação de {$review->business->name} recusada.");
    }
}
