<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBusinessProfileRequest;
use App\Models\Business;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BusinessProfileController extends Controller
{
    public function index(Request $request): View
    {
        $businesses = $request->user()
            ->businesses()
            ->with('category')
            ->orderBy('name')
            ->get();

        return view('dashboard.businesses.index', [
            'businesses' => $businesses,
        ]);
    }

    public function edit(Business $business): View
    {
        Gate::authorize('update', $business);

        $categories = Category::query()
            ->where('type', 'guide')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dashboard.businesses.edit', [
            'business' => $business,
            'categories' => $categories,
        ]);
    }

    public function update(UpdateBusinessProfileRequest $request, Business $business): RedirectResponse
    {
        Gate::authorize('update', $business);

        $business->update($request->validated());

        return redirect()
            ->route('dashboard.businesses.edit', $business)
            ->with('status', 'Perfil da empresa atualizado com sucesso.');
    }
}
