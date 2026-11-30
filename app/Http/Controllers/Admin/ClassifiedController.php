<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ClassifiedStatus;
use App\Http\Controllers\Controller;
use App\Models\Classified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassifiedController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::enum(ClassifiedStatus::class)],
            'q' => ['nullable', 'string', 'max:255'],
        ]);
        $status = ClassifiedStatus::tryFrom($filters['status'] ?? '') ?? ClassifiedStatus::PENDING;

        $classifieds = Classified::query()
            ->with(['category', 'user', 'images', 'reviewer'])
            ->where('status', $status)
            ->when($filters['q'] ?? null, fn ($query, string $search) => $query->where('title', 'like', "%{$search}%"))
            ->when($status === ClassifiedStatus::PENDING, fn ($query) => $query->oldest('updated_at'), fn ($query) => $query->latest('updated_at'))
            ->paginate(15)
            ->withQueryString();

        $counts = Classified::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.classifieds.index', [
            'classifieds' => $classifieds,
            'status' => $status,
            'counts' => $counts,
            'search' => $filters['q'] ?? '',
        ]);
    }

    public function approve(Request $request, Classified $classified): RedirectResponse
    {
        if ($classified->status !== ClassifiedStatus::PENDING) {
            return back()->with('error', 'Só anúncios em análise podem ser aprovados.');
        }

        $classified->update([
            'status' => ClassifiedStatus::PUBLISHED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'review_notes' => null,
            'published_at' => $classified->published_at ?? now(),
            'expires_at' => now()->addDays(Classified::LIFETIME_DAYS),
        ]);

        return back()->with('status', "Anúncio \"{$classified->title}\" publicado.");
    }

    public function reject(Request $request, Classified $classified): RedirectResponse
    {
        if (! in_array($classified->status, [ClassifiedStatus::PENDING, ClassifiedStatus::PUBLISHED], true)) {
            return back()->with('error', 'Este anúncio não pode ser recusado.');
        }

        $validated = $request->validate([
            'review_notes' => ['required', 'string', 'max:1000'],
        ], [
            'review_notes.required' => 'Informe o motivo da recusa; ele é mostrado para quem anunciou.',
        ]);

        $classified->update([
            'status' => ClassifiedStatus::REJECTED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'review_notes' => $validated['review_notes'],
        ]);

        return back()->with('status', "Anúncio \"{$classified->title}\" recusado.");
    }

    public function destroy(Classified $classified): RedirectResponse
    {
        $classified->delete();

        return back()->with('status', 'Anúncio removido definitivamente.');
    }
}
