<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\ClassifiedStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OverviewController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $classifieds = $user->classifieds()->get(['id', 'status', 'expires_at']);

        return view('dashboard', [
            'classifiedStats' => [
                'published' => $classifieds->filter->isVisible()->count(),
                'pending' => $classifieds->where('status', ClassifiedStatus::PENDING)->count(),
                'attention' => $classifieds->filter(fn ($classified) => $classified->status === ClassifiedStatus::REJECTED || $classified->canBeRenewed())->count(),
            ],
            'businesses' => $user->businesses()->with('category')->orderBy('name')->get(),
            'claims' => $user->businessClaims()->with('business')->latest()->limit(10)->get(),
        ]);
    }
}
