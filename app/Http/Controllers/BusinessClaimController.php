<?php

namespace App\Http\Controllers;

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessStatus;
use App\Http\Requests\ClaimBusinessRequest;
use App\Models\Business;
use App\Models\BusinessClaim;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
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

    public function storeRegistration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where(fn ($query) => $query->where('type', 'guide')->where('is_active', true))],
            'description' => ['nullable', 'string', 'max:5000'],
            'address' => ['nullable', 'string', 'max:255'],
            'neighborhood' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'responsible_name' => ['required', 'string', 'max:255'],
            'responsible_email' => ['required', 'email', 'max:255'],
            'responsible_phone' => ['required', 'string', 'max:30'],
            'proof' => ['required', 'string', 'max:2000'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $slug = $this->uniqueSlug($validated['name']);

        $business = Business::query()->create([
            'category_id' => $validated['category_id'] ?? null,
            'name' => $validated['name'],
            'slug' => $slug,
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

        return redirect()
            ->route('guide.index')
            ->with('status', 'Solicitação de cadastro enviada para análise do administrador.');
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base !== '' ? $base : Str::random(8);
        $suffix = 2;

        while (Business::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
