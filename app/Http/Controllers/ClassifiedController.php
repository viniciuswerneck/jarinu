<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Classified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ClassifiedController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('categoria', ''));

        $classifieds = Classified::query()
            ->visible()
            ->with(['category', 'coverImage'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('neighborhood', 'like', "%{$search}%");
                });
            })
            ->when($categorySlug !== '', function ($query) use ($categorySlug) {
                $query->whereHas('category', fn ($query) => $query->where('type', 'classified')->where('slug', $categorySlug));
            })
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('classifieds.index', [
            'classifieds' => $classifieds,
            'categories' => Category::query()->where('type', 'classified')->where('is_active', true)->orderBy('name')->get(),
            'search' => $search,
            'categorySlug' => $categorySlug,
        ]);
    }

    public function show(Request $request, Classified $classified): View
    {
        $isPreview = ! $classified->isVisible();

        abort_if($isPreview && ! ($request->user() && Gate::forUser($request->user())->allows('update', $classified)), 404);

        $classified->load(['category', 'images', 'user']);

        return view('classifieds.show', [
            'classified' => $classified,
            'isPreview' => $isPreview,
        ]);
    }
}
