<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\ClassifiedStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClassifiedRequest;
use App\Models\Category;
use App\Models\Classified;
use App\Models\ClassifiedImage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClassifiedController extends Controller
{
    public function index(Request $request): View
    {
        $classifieds = $request->user()
            ->classifieds()
            ->with(['category', 'coverImage'])
            ->latest()
            ->get();

        return view('dashboard.classifieds.index', [
            'classifieds' => $classifieds,
        ]);
    }

    public function create(): View
    {
        return view('dashboard.classifieds.create', [
            'categories' => $this->categories(),
        ]);
    }

    public function store(ClassifiedRequest $request): RedirectResponse
    {
        $classified = DB::transaction(function () use ($request) {
            $classified = $request->user()->classifieds()->create([
                ...$request->classifiedAttributes(),
                'slug' => Classified::uniqueSlug($request->validated('title')),
                'status' => ClassifiedStatus::PENDING,
            ]);

            $this->storeImages($classified, $request->file('images', []));

            return $classified;
        });

        return redirect()
            ->route('dashboard.classifieds.index')
            ->with('status', "Anúncio \"{$classified->title}\" enviado para análise. Avisaremos aqui quando for publicado.");
    }

    public function edit(Classified $classified): View
    {
        Gate::authorize('update', $classified);
        abort_if($classified->status === ClassifiedStatus::CLOSED, 403);

        $classified->load('images');

        return view('dashboard.classifieds.edit', [
            'classified' => $classified,
            'categories' => $this->categories(),
        ]);
    }

    public function update(ClassifiedRequest $request, Classified $classified): RedirectResponse
    {
        Gate::authorize('update', $classified);
        abort_if($classified->status === ClassifiedStatus::CLOSED, 403);

        DB::transaction(function () use ($request, $classified) {
            $classified->update([
                ...$request->classifiedAttributes(),
                'status' => ClassifiedStatus::PENDING,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'review_notes' => null,
            ]);

            $removed = $classified->images()->whereIn('id', $request->validated('remove_images', []))->get();
            $this->deleteImages($removed);

            $this->storeImages($classified, $request->file('images', []));
        });

        return redirect()
            ->route('dashboard.classifieds.index')
            ->with('status', 'Anúncio atualizado e reenviado para análise.');
    }

    public function renew(Classified $classified): RedirectResponse
    {
        Gate::authorize('update', $classified);

        if (! $classified->canBeRenewed()) {
            return back()->with('error', 'Este anúncio ainda não pode ser renovado.');
        }

        $classified->update(['expires_at' => now()->addDays(Classified::LIFETIME_DAYS)]);

        return back()->with('status', 'Anúncio renovado por mais '.Classified::LIFETIME_DAYS.' dias.');
    }

    public function close(Classified $classified): RedirectResponse
    {
        Gate::authorize('update', $classified);

        $classified->update(['status' => ClassifiedStatus::CLOSED]);

        return back()->with('status', 'Anúncio encerrado. Ele não aparece mais nos classificados.');
    }

    public function destroy(Classified $classified): RedirectResponse
    {
        Gate::authorize('delete', $classified);

        $this->deleteImages($classified->images);
        $classified->delete();

        return redirect()
            ->route('dashboard.classifieds.index')
            ->with('status', 'Anúncio removido.');
    }

    /**
     * @return Collection<int, Category>
     */
    private function categories(): Collection
    {
        return Category::query()
            ->where('type', 'classified')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * @param  array<int, UploadedFile>  $files
     */
    private function storeImages(Classified $classified, array $files): void
    {
        $position = (int) $classified->images()->max('position');

        foreach ($files as $file) {
            $classified->images()->create([
                'path' => $file->store("classifieds/{$classified->id}", 'public'),
                'position' => ++$position,
            ]);
        }
    }

    /**
     * @param  Collection<int, ClassifiedImage>  $images
     */
    private function deleteImages(Collection $images): void
    {
        Storage::disk('public')->delete($images->pluck('path')->all());
        $images->each->delete();
    }
}
