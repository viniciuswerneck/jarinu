<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function historyIndex(): View
    {
        return view('pages.history-index', [
            'pages' => Page::query()->published()->section(Page::SECTION_HISTORY)->get(),
        ]);
    }

    public function history(Request $request, string $slug): View
    {
        return $this->render($request, Page::SECTION_HISTORY, $slug);
    }

    public function tourismIndex(): View
    {
        return view('pages.tourism-index', [
            'pages' => Page::query()->published()->section(Page::SECTION_TOURISM)->get(),
        ]);
    }

    public function tourism(Request $request, string $slug): View
    {
        return $this->render($request, Page::SECTION_TOURISM, $slug);
    }

    public function show(Request $request, string $slug): View
    {
        return $this->render($request, Page::SECTION_INSTITUTIONAL, $slug);
    }

    private function render(Request $request, string $section, string $slug): View
    {
        $page = Page::query()
            ->where('section', $section)
            ->where('slug', $slug)
            ->when(! $request->user()?->isAdmin(), fn ($query) => $query->published())
            ->firstOrFail();

        $siblings = Page::query()->published()->section($section)->get(['id', 'section', 'title', 'slug']);

        return view('pages.show', [
            'page' => $page,
            'siblings' => $siblings,
        ]);
    }
}
