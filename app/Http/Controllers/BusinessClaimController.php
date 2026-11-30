<?php

namespace App\Http\Controllers;

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessStatus;
use App\Http\Requests\ClaimBusinessRequest;
use App\Http\Requests\RegisterBusinessRequest;
use App\Models\Business;
use App\Models\BusinessClaim;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BusinessClaimController extends Controller
{
    public function create(Business $business): View
    {
        abort_if($business->is_claimed, 403);
        abort_unless($business->status === BusinessStatus::PUBLISHED, 404);

        return view('guide.claim', [
            'business' => $business,
        ]);
    }

    public function store(ClaimBusinessRequest $request, Business $business): RedirectResponse
    {
        abort_if($business->is_claimed, 403);
        abort_unless($business->status === BusinessStatus::PUBLISHED, 404);

        $existingPending = BusinessClaim::query()
            ->where('business_id', $business->id)
            ->where('user_id', $request->user()->id)
            ->where('status', BusinessClaimStatus::PENDING)
            ->exists();

        if ($existingPending) {
            return redirect()
                ->route('guide.show', $business)
                ->with('status', 'Você já tem uma solicitação pendente para esta empresa.');
        }

        BusinessClaim::query()->create([
            ...$request->validated(),
            'business_id' => $business->id,
            'user_id' => $request->user()->id,
            'status' => BusinessClaimStatus::PENDING,
            'is_new_business' => false,
        ]);

        return redirect()
            ->route('guide.show', $business)
            ->with('status', 'Solicitação de reivindicação enviada para análise.');
    }

    public function createRegistration(): View
    {
        $categories = Category::query()
            ->where('type', 'guide')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('guide.register-business', [
            'categories' => $categories,
        ]);
    }

    public function storeRegistration(RegisterBusinessRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated): void {
            $business = Business::query()->create([
                'category_id' => $validated['category_id'] ?? null,
                'name' => $validated['name'],
                'slug' => Business::uniqueSlug($validated['name']),
                'description' => $validated['description'] ?? null,
                'address' => $validated['address'] ?? null,
                'neighborhood' => $validated['neighborhood'] ?? null,
                'city' => 'Jarinu',
                'state' => 'SP',
                'phone' => $validated['phone'] ?? null,
                'whatsapp' => $validated['whatsapp'] ?? null,
                'email' => $validated['email'] ?? null,
                'website' => $validated['website'] ?? null,
                'status' => BusinessStatus::DRAFT,
                'is_claimed' => false,
            ]);

            BusinessClaim::query()->create([
                'business_id' => $business->id,
                'user_id' => $request->user()->id,
                'responsible_name' => $validated['responsible_name'],
                'responsible_email' => $validated['responsible_email'],
                'responsible_phone' => $validated['responsible_phone'],
                'proof' => $validated['proof'],
                'message' => $validated['message'] ?? null,
                'status' => BusinessClaimStatus::PENDING,
                'is_new_business' => true,
            ]);
        });

        return redirect()
            ->route('guide.index')
            ->with('status', 'Solicitação de cadastro enviada para análise do administrador.');
    }
}
