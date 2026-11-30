<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $type = $this->requestedType($request);

        $categories = Category::query()
            ->where('type', $type)
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.categories.index', [
            'categories' => $categories,
            'type' => $type,
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.categories.create', [
            'type' => $this->requestedType($request),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $category = Category::query()->create($request->validated());

        return $this->redirectToIndex($category->type, 'Categoria criada com sucesso.');
    }

    public function edit(Category $category): View
    {
        $this->ensureManagedType($category);

        return view('admin.categories.edit', [
            'category' => $category,
            'type' => $category->type,
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $this->ensureManagedType($category);

        $category->update($request->validated());

        return $this->redirectToIndex($category->type, 'Categoria atualizada com sucesso.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->ensureManagedType($category);

        $category->delete();

        return $this->redirectToIndex($category->type, 'Categoria removida com sucesso.');
    }

    private function requestedType(Request $request): string
    {
        $type = (string) $request->query('tipo', 'guide');

        abort_unless(array_key_exists($type, Category::TYPES), 404);

        return $type;
    }

    private function redirectToIndex(string $type, string $message): RedirectResponse
    {
        $parameters = $type === 'guide' ? [] : ['tipo' => $type];

        return redirect()
            ->route('admin.categories.index', $parameters)
            ->with('status', $message);
    }

    private function ensureManagedType(Category $category): void
    {
        abort_unless(array_key_exists($category->type, Category::TYPES), 404);
    }
}
