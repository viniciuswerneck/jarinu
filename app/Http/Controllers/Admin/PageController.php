<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $section = array_key_exists((string) $request->query('secao'), Page::SECTIONS)
            ? (string) $request->query('secao')
            : Page::SECTION_HISTORY;

        return view('admin.pages.index', [
            'pages' => Page::query()->section($section)->with('editor')->get(),
            'section' => $section,
        ]);
    }

    public function create(Request $request): View
    {
        $section = array_key_exists((string) $request->query('secao'), Page::SECTIONS)
            ? (string) $request->query('secao')
            : Page::SECTION_HISTORY;

        return view('admin.pages.create', [
            'page' => new Page(['section' => $section, 'is_published' => true]),
        ]);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $page = Page::query()->create([
            ...$request->pageAttributes(),
            'updated_by' => $request->user()->id,
        ]);

        $this->syncCover($request, $page);

        return redirect()
            ->route('admin.pages.index', ['secao' => $page->section])
            ->with('status', "Página \"{$page->title}\" criada.");
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', [
            'page' => $page,
        ]);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $page->update([
            ...$request->pageAttributes(),
            'updated_by' => $request->user()->id,
        ]);

        $this->syncCover($request, $page);

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('status', 'Página atualizada.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();

        return redirect()
            ->route('admin.pages.index', ['secao' => $page->section])
            ->with('status', 'Página removida.');
    }

    private function syncCover(PageRequest $request, Page $page): void
    {
        $replacing = $request->hasFile('cover');

        if (($replacing || $request->validated('remove_cover')) && $page->cover_image_path) {
            Storage::disk('public')->delete($page->cover_image_path);
            $page->cover_image_path = null;
        }

        if ($replacing) {
            $page->cover_image_path = $request->file('cover')->store("pages/{$page->id}", 'public');
        }

        $page->save();
    }
}
