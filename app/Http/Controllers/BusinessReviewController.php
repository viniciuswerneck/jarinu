<?php

namespace App\Http\Controllers;

use App\Enums\BusinessReviewStatus;
use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\BusinessReview;
use App\Notifications\NewBusinessReview;
use App\Support\AdminNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BusinessReviewController extends Controller
{
    public function store(Request $request, Business $business): RedirectResponse
    {
        abort_unless($business->status === BusinessStatus::PUBLISHED, 404);

        try {
            $validated = $request->validate([
                'rating' => ['required', 'integer', 'between:1,5'],
                'comment' => ['nullable', 'string', 'max:1000'],
            ], [
                'rating.required' => 'Escolha de 1 a 5 estrelas.',
                'rating.between' => 'Escolha de 1 a 5 estrelas.',
                'comment.max' => 'O comentário pode ter até 1000 caracteres.',
            ]);
        } catch (ValidationException $exception) {
            throw $exception->redirectTo(route('guide.show', $business).'#avaliacoes');
        }

        $review = BusinessReview::query()->updateOrCreate(
            ['business_id' => $business->id, 'user_id' => $request->user()->id],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
                'status' => BusinessReviewStatus::PENDING,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ],
        );

        AdminNotifier::notify(new NewBusinessReview($review));

        return redirect()->to(route('guide.show', $business).'#avaliacoes')
            ->with('review_status', 'Obrigado! Sua avaliação foi enviada e aparece depois de aprovada.');
    }
}
