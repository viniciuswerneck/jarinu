<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BusinessCorrectionStatus;
use App\Http\Controllers\Controller;
use App\Models\BusinessCorrection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BusinessCorrectionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::enum(BusinessCorrectionStatus::class)],
        ]);
        $status = BusinessCorrectionStatus::tryFrom($filters['status'] ?? '') ?? BusinessCorrectionStatus::PENDING;

        $corrections = BusinessCorrection::query()
            ->with(['business:id,name,slug', 'user:id,name,email', 'resolver:id,name'])
            ->where('status', $status)
            ->when($status === BusinessCorrectionStatus::PENDING, fn ($query) => $query->oldest(), fn ($query) => $query->latest('resolved_at'))
            ->paginate(15)
            ->withQueryString();

        return view('admin.corrections.index', [
            'corrections' => $corrections,
            'status' => $status,
            'counts' => BusinessCorrection::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function resolve(Request $request, BusinessCorrection $correction): RedirectResponse
    {
        if ($correction->status === BusinessCorrectionStatus::RESOLVED) {
            return back()->with('error', 'Esta correção já foi resolvida.');
        }

        $correction->update([
            'status' => BusinessCorrectionStatus::RESOLVED,
            'resolved_by' => $request->user()->id,
            'resolved_at' => now(),
        ]);

        return back()->with('status', "Correção de {$correction->business->name} marcada como resolvida.");
    }
}
