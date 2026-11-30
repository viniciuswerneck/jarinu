<?php

namespace App\Http\Controllers;

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\BusinessPost;
use App\Models\Category;
use App\Models\Classified;
use App\Models\Event;
use App\Models\Page;
use Illuminate\Support\Collection;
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
            'statCards' => $this->statCards(),
        ]);
    }

    /**
     * @return Collection<int, array{route: string, value: int, label: string, icon: string, tone: string}>
     */
    private function statCards(): Collection
    {
        $businesses = Business::query()->where('status', BusinessStatus::PUBLISHED)->count();
        $events = Event::query()->published()->upcoming()->count();
        $classifieds = Classified::query()->visible()->count();

        return collect([
            ['route' => 'guide.index', 'value' => $businesses, 'label' => $businesses === 1 ? 'comércio ou serviço no guia' : 'comércios e serviços no guia', 'icon' => 'store', 'tone' => 'bg-brand-600'],
            ['route' => 'events.index', 'value' => $events, 'label' => $events === 1 ? 'evento programado' : 'eventos programados', 'icon' => 'calendar', 'tone' => 'bg-clay-500'],
            ['route' => 'classifieds.index', 'value' => $classifieds, 'label' => $classifieds === 1 ? 'anúncio nos classificados' : 'anúncios nos classificados', 'icon' => 'tag', 'tone' => 'bg-sun-500'],
        ])->filter(fn (array $stat) => $stat['value'] > 0)->values();
    }
}
