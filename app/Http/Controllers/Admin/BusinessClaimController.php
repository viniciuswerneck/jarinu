<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessStatus;
use App\Exceptions\BusinessAlreadyClaimedException;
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
            // Pendentes primeiro (das mais antigas), para o link da fila do painel cair na primeira página.
            ->orderByRaw('case when status = ? then 0 else 1 end', [BusinessClaimStatus::PENDING->value])
            ->orderByRaw('case when status = ? then created_at end asc', [BusinessClaimStatus::PENDING->value])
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
                    throw new BusinessAlreadyClaimedException;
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
        } catch (BusinessAlreadyClaimedException) {
            return redirect()
                ->route('admin.claims.index')
                ->with('error', 'Esta empresa já foi reivindicada.');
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

        DB::transaction(function () use ($request, $claim, $validated): void {
            $claim->update([
                'status' => BusinessClaimStatus::REJECTED,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_notes' => $validated['review_notes'] ?? null,
            ]);

            if ($claim->is_new_business && $claim->business->status === BusinessStatus::DRAFT) {
                $claim->business->update(['status' => BusinessStatus::REJECTED]);
            }
        });

        return redirect()
            ->route('admin.claims.index')
            ->with('status', 'Reivindicação recusada.');
    }
}
