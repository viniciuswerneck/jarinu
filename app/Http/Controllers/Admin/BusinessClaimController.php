<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessStatus;
use App\Http\Controllers\Controller;
use App\Models\BusinessClaim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        $business = $claim->business;

        if ($business->is_claimed) {
            return redirect()
                ->route('admin.claims.index')
                ->with('error', 'Esta empresa já foi reivindicada.');
        }

        try {
            DB::transaction(function () use ($request, $claim, $business): void {
                $lockedBusiness = $business->newQuery()
                    ->whereKey($business->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedBusiness->is_claimed) {
                    throw new \RuntimeException('Business already claimed.');
                }

                $claim->update([
                    'status' => BusinessClaimStatus::APPROVED,
                    'reviewed_by' => $request->user()->id,
                    'reviewed_at' => now(),
                ]);

                $lockedBusiness->is_claimed = true;
                if ($claim->is_new_business) {
                    $lockedBusiness->status = BusinessStatus::PUBLISHED;
                }
                $lockedBusiness->save();

                $lockedBusiness->responsibles()->syncWithoutDetaching([
                    $claim->user_id => ['role' => 'owner'],
                ]);

                BusinessClaim::query()
                    ->where('business_id', $lockedBusiness->id)
                    ->whereKeyNot($claim->id)
                    ->where('status', BusinessClaimStatus::PENDING)
                    ->update([
                        'status' => BusinessClaimStatus::REJECTED,
                        'reviewed_by' => $request->user()->id,
                        'reviewed_at' => now(),
                        'review_notes' => 'Outra reivindicação foi aprovada.',
                    ]);
            });
        } catch (\RuntimeException $exception) {
            if ($exception->getMessage() === 'Business already claimed.') {
                return redirect()
                    ->route('admin.claims.index')
                    ->with('error', 'Esta empresa já foi reivindicada.');
            }

            throw $exception;
        }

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
