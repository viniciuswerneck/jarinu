<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BusinessStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBusinessRequest;
use App\Http\Requests\UpdateBusinessProfileRequest;
use App\Models\Business;
use App\Models\Category;
use App\Services\Business\BusinessImageService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BusinessController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'categoria' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::enum(BusinessStatus::class)],
            'reivindicada' => ['nullable', 'in:sim,nao'],
        ]);

        $businesses = Business::query()
            ->with('category')
            ->withCount('responsibles')
            ->when($filters['q'] ?? null, function ($query, string $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('neighborhood', 'like', "%{$search}%");
                });
            })
            ->when($filters['categoria'] ?? null, fn ($query, $categoryId) => $query->where('category_id', $categoryId))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['reivindicada'] ?? null, fn ($query, $claimed) => $query->where('is_claimed', $claimed === 'sim'))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.businesses.index', [
            'businesses' => $businesses,
            'categories' => $this->guideCategories(),
            'statuses' => BusinessStatus::cases(),
            'filters' => $filters,
        ]);
    }

    public function edit(Business $business): View
    {
        $business->load(['responsibles', 'claims' => fn ($query) => $query->with('user')->latest(), 'images']);

        return view('admin.businesses.edit', [
            'business' => $business,
            'categories' => $this->guideCategories(),
            'statuses' => BusinessStatus::cases(),
        ]);
    }

    public function update(UpdateBusinessRequest $request, Business $business, BusinessImageService $images): RedirectResponse
    {
        $this->syncImages($request, $business, $images);
        $business->update($request->validated());

        return redirect()
            ->route('admin.businesses.edit', $business)
            ->with('status', 'Empresa atualizada com sucesso.');
    }

    private function syncImages(UpdateBusinessProfileRequest $request, Business $business, BusinessImageService $images): void
    {
        if ($request->boolean('remove_logo') && $business->logo_path) {
            $images->deleteImage($business->logo_path, $images->variantsFor($business->logo_path));
            $business->logo_path = null;
        }

        if ($request->hasFile('logo')) {
            if ($business->logo_path) {
                $images->deleteImage($business->logo_path, $images->variantsFor($business->logo_path));
            }

            $stored = $images->storeImage($request->file('logo'), "businesses/{$business->id}/logo");
            $business->logo_path = $stored['path'];
        }

        $removeGallery = collect($request->input('remove_gallery', []))
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->all();

        if ($removeGallery !== []) {
            $business->images()->whereIn('id', $removeGallery)->get()->each->delete();
        }

        $galleryFiles = $request->file('gallery', []);
        if (is_array($galleryFiles) && $galleryFiles !== []) {
            $nextPosition = (int) $business->images()->max('position');
            foreach (array_values($galleryFiles) as $index => $file) {
                if (! $file) {
                    continue;
                }

                $stored = $images->storeImage($file, "businesses/{$business->id}/gallery");
                $business->images()->create([
                    'path' => $stored['path'],
                    'variants' => $stored['variants'],
                    'position' => $nextPosition + $index + 1,
                ]);
            }
        }

        if ($business->isDirty('logo_path')) {
            $business->save();
        }
    }

    /**
     * @return Collection<int, Category>
     */
    private function guideCategories(): Collection
    {
        return Category::query()
            ->where('type', 'guide')
            ->orderBy('name')
            ->get();
    }

    public function publish(Business $business): RedirectResponse
    {
        $business->update(['status' => BusinessStatus::PUBLISHED]);

        return back()->with('status', "{$business->name} publicada no guia.");
    }

    public function destroy(Request $request, Business $business): RedirectResponse
    {
        if ($business->is_claimed) {
            return back()->with('error', "{$business->name} é reivindicada e tem responsável: para tirá-la do ar, mude o status para Inativa na edição.");
        }

        $business->delete();

        // Vindo da edição, "voltar" cairia na página da empresa que acabou de ser apagada.
        $redirect = $request->input('from') === 'edit' ? to_route('admin.businesses.index') : back();

        return $redirect->with('status', "{$business->name} apagada.");
    }

    public function bulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['publish', 'delete'])],
            'ids' => ['required', 'array', 'min:1', 'max:200'],
            'ids.*' => ['integer'],
        ], [
            'ids.required' => 'Selecione pelo menos uma empresa.',
        ]);

        $query = Business::query()->whereIn('id', $validated['ids']);

        if ($validated['action'] === 'publish') {
            $count = $query->update(['status' => BusinessStatus::PUBLISHED]);

            return back()->with('status', $count === 1 ? '1 empresa publicada.' : "{$count} empresas publicadas.");
        }

        $kept = (clone $query)->where('is_claimed', true)->count();
        $deleted = 0;
        foreach ($query->where('is_claimed', false)->get() as $business) {
            $business->delete();
            $deleted++;
        }

        $message = $deleted === 1 ? '1 empresa apagada.' : "{$deleted} empresas apagadas.";
        if ($kept > 0) {
            $message .= $kept === 1 ? ' 1 reivindicada foi mantida.' : " {$kept} reivindicadas foram mantidas.";
        }

        return back()->with('status', $message);
    }
}
