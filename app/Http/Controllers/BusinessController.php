<?php

namespace App\Http\Controllers;

use App\Enums\BusinessStatus;
use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusinessController extends Controller
{
    public function show(Request $request, Business $business): View
    {
        abort_unless($business->status === BusinessStatus::PUBLISHED || $request->user()?->isAdmin(), 404);

        $business->load([
            'category',
            'images',
            'posts' => fn ($query) => $query->published()->latest('published_at')->latest(),
            'approvedReviews' => fn ($query) => $query->with('user:id,name')->latest()->limit(20),
        ])->loadAvg('approvedReviews', 'rating')->loadCount('approvedReviews');

        return view('guide.show', [
            'business' => $business,
            'myReview' => $request->user()
                ? $business->reviews()->where('user_id', $request->user()->id)->first()
                : null,
        ]);
    }
}
