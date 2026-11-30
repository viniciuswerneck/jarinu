<?php

namespace App\Http\Controllers;

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuideController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('categoria', ''));

        $categories = Category::query()
            ->where('type', 'guide')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $businesses = Business::query()
            ->with('category')
            ->where('status', BusinessStatus::PUBLISHED)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('neighborhood', 'like', "%{$search}%");
                });
            })
            ->when($categorySlug !== '', function ($query) use ($categorySlug) {
                $query->whereHas('category', function ($query) use ($categorySlug) {
                    $query->where('slug', $categorySlug)
                        ->where('type', 'guide')
                        ->where('is_active', true);
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('guide.index', [
            'businesses' => $businesses,
            'categories' => $categories,
            'search' => $search,
            'categorySlug' => $categorySlug,
        ]);
    }
}
