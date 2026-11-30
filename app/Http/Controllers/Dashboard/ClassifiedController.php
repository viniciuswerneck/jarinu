<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\ClassifiedStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClassifiedRequest;
use App\Models\Category;
use App\Models\Classified;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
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

            $classified->images()->whereIn('id', $request->validated('remove_images', []))->get()->each->delete();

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

    public function pause(Classified $classified): RedirectResponse
    {
        Gate::authorize('update', $classified);

        if ($classified->status !== ClassifiedStatus::PUBLISHED) {
            return back()->with('error', 'Só anúncios publicados podem ser pausados.');
        }

        $classified->update(['status' => ClassifiedStatus::PAUSED]);

        return back()->with('status', 'Anúncio pausado. Ele saiu dos classificados e você pode reativar quando quiser.');
    }

    public function unpause(Classified $classified): RedirectResponse
    {
        Gate::authorize('update', $classified);

        if ($classified->status !== ClassifiedStatus::PAUSED) {
            return back()->with('error', 'Só anúncios pausados podem ser reativados.');
        }

        if ($classified->expires_at?->isPast()) {
            return back()->with('error', 'Este anúncio expirou. Renove-o para voltar aos classificados.');
        }

        $classified->update(['status' => ClassifiedStatus::PUBLISHED]);

        return back()->with('status', 'Anúncio reativado. Ele voltou a aparecer nos classificados.');
    }

    public function destroy(Classified $classified): RedirectResponse
    {
        Gate::authorize('delete', $classified);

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
}
