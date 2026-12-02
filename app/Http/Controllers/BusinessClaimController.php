<?php

namespace App\Http\Controllers;

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessStatus;
use App\Http\Requests\ClaimBusinessRequest;
use App\Http\Requests\RegisterBusinessRequest;
use App\Models\Business;
use App\Models\BusinessClaim;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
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

    public function suggestions(Request $request): JsonResponse
    {
        $raw = $request->query('name', '');

        if (! is_string($raw)) {
            return response()->json([]);
        }

        $name = trim($raw);
        $normalized = $this->normalizeSuggestionName($name);

        if ($normalized === '' || mb_strlen($normalized) < 3) {
            return response()->json([]);
        }

        $businesses = Business::query()
            ->where('status', BusinessStatus::PUBLISHED)
            ->latest('id')
            ->limit(300)
            ->get(['id', 'name', 'slug', 'is_claimed']);

        $suggestions = $businesses
            ->filter(fn (Business $business) => $this->isSimilarBusinessName($normalized, $this->normalizeSuggestionName($business->name)))
            ->take(5)
            ->map(fn (Business $business): array => [
                'name' => $business->name,
                'slug' => $business->slug,
                'url' => route('guide.show', $business),
                'claim_url' => route('guide.claim.create', $business),
                'is_claimed' => (bool) $business->is_claimed,
            ])
            ->values();

        return response()->json($suggestions);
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

    private function normalizeSuggestionName(string $name): string
    {
        $normalized = Str::of($name)
            ->ascii()
            ->lower()
            ->replaceMatches('/[^a-z0-9\s]/', ' ')
            ->squish()
            ->value();

        return $normalized;
    }

    private function isSimilarBusinessName(string $needle, string $haystack): bool
    {
        if ($needle === '' || $haystack === '') {
            return false;
        }

        if (str_contains($haystack, $needle) || str_contains($needle, $haystack)) {
            return true;
        }

        $needleLength = mb_strlen($needle);
        $haystackLength = mb_strlen($haystack);

        if ($needleLength > 255 || $haystackLength > 255) {
            $needle = mb_substr($needle, 0, 255);
            $haystack = mb_substr($haystack, 0, 255);
            $needleLength = mb_strlen($needle);
        }

        $distance = levenshtein($needle, $haystack);
        $threshold = max(2, (int) floor($needleLength / 4));

        return $distance <= $threshold;
    }
}
