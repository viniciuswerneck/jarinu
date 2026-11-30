<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessStatus;
use App\Http\Controllers\Controller;
use App\Models\BusinessClaim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusinessClaimController extends Controller
{
    public function index(): View
    {
        $claims = BusinessClaim::query()
            ->with(['business.category', 'user', 'reviewer'])
            ->latest()
            ->paginate(20);

        return view('admin.claims.index', [
            'claims' => $claims,
        ]);
    }

    public function approve(Request $request, BusinessClaim $claim): RedirectResponse
    {
        if ($claim->status !== BusinessClaimStatus::PENDING) {
            return redirect()
                ->route('admin.claims.index')
                ->with('status', 'Esta solicitação já foi analisada.');
        }

        $claim->update([
            'status' => BusinessClaimStatus::APPROVED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        $business = $claim->business;
        $business->is_claimed = true;
        if ($claim->is_new_business) {
            $business->status = BusinessStatus::PUBLISHED;
        }
        $business->save();

        $business->responsibles()->syncWithoutDetaching([
            $claim->user_id => ['role' => 'owner'],
        ]);

        return redirect()
            ->route('admin.claims.index')
            ->with('status', 'Reivindicação aprovada com sucesso.');
    }

    public function reject(Request $request, BusinessClaim $claim): RedirectResponse
    {
        if ($claim->status !== BusinessClaimStatus::PENDING) {
            return redirect()
                ->route('admin.claims.index')
                ->with('status', 'Esta solicitação já foi analisada.');
        }

        $validated = $request->validate([
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $claim->update([
            'status' => BusinessClaimStatus::REJECTED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'review_notes' => $validated['review_notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.claims.index')
            ->with('status', 'Reivindicação recusada.');
    }
}
