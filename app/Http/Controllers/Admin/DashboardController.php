<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessStatus;
use App\Enums\ClassifiedStatus;
use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\BusinessClaim;
use App\Models\Classified;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Usuários', 'value' => User::query()->count(), 'description' => 'Contas registradas no portal'],
                ['label' => 'Empresas', 'value' => Business::query()->where('status', BusinessStatus::PUBLISHED)->count(), 'description' => 'Perfis publicados no guia'],
                ['label' => 'Reivindicações pendentes', 'value' => BusinessClaim::query()->where('status', BusinessClaimStatus::PENDING)->count(), 'description' => 'Aguardando análise'],
                ['label' => 'Classificados em análise', 'value' => Classified::query()->where('status', ClassifiedStatus::PENDING)->count(), 'description' => 'Aguardando moderação'],
            ],
        ]);
    }
}
