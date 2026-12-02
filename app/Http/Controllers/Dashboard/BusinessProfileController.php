<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBusinessProfileRequest;
use App\Models\Business;
use App\Models\Category;
use App\Services\Business\BusinessImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BusinessProfileController extends Controller
{
    public function index(Request $request): View
    {
        $businesses = $request->user()
            ->businesses()
            ->with('category')
            ->withCount('images')
            ->orderBy('name')
            ->get();

        return view('dashboard.businesses.index', [
            'businesses' => $businesses,
        ]);
    }

    public function edit(Business $business): View
    {
        Gate::authorize('update', $business);

        $business->load('images');

        $categories = Category::query()
            ->where('type', 'guide')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dashboard.businesses.edit', [
            'business' => $business,
            'categories' => $categories,
        ]);
    }

    public function update(UpdateBusinessProfileRequest $request, Business $business, BusinessImageService $images): RedirectResponse
    {
        Gate::authorize('update', $business);

        $this->syncImages($request, $business, $images);
        $business->update($request->validated());

        return redirect()
            ->route('dashboard.businesses.edit', $business)
            ->with('status', 'Perfil da empresa atualizado com sucesso.');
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
}
