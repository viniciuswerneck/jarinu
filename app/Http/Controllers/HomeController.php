<?php

namespace App\Http\Controllers;

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\BusinessPost;
use App\Models\Category;
use App\Models\Classified;
use App\Models\Event;
use App\Models\Page;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $publishedBusinesses = fn ($query) => $query->where('status', BusinessStatus::PUBLISHED);

        return view('home', [
            'guideCategories' => Category::query()
                ->where('type', 'guide')
                ->where('is_active', true)
                ->whereHas('businesses', $publishedBusinesses)
                ->withCount(['businesses' => $publishedBusinesses])
                ->orderByDesc('businesses_count')
                ->orderBy('name')
                ->limit(8)
                ->get(),
            'events' => Event::query()
                ->published()
                ->upcoming()
                ->with('category')
                ->orderByDesc('is_featured')
                ->orderBy('starts_at')
                ->limit(3)
                ->get()
                ->sortBy('starts_at')
                ->values(),
            'classifieds' => Classified::query()
                ->visible()
                ->with(['category', 'coverImage'])
                ->latest('published_at')
                ->limit(4)
                ->get(),
            'posts' => BusinessPost::query()
                ->published()
                ->whereHas('business', $publishedBusinesses)
                ->with('business')
                ->latest('published_at')
                ->limit(3)
                ->get(),
            'historyPages' => Page::query()->published()->section(Page::SECTION_HISTORY)->limit(3)->get(),
            'stats' => [
                'businesses' => Business::query()->where('status', BusinessStatus::PUBLISHED)->count(),
                'events' => Event::query()->published()->upcoming()->count(),
                'classifieds' => Classified::query()->visible()->count(),
            ],
        ]);
    }
}
