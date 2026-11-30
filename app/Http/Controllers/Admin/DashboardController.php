<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BusinessStatus;
use App\Enums\ClassifiedStatus;
use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Classified;
use App\Models\Event;
use App\Models\User;
use App\Support\AdminPendingQueue;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(AdminPendingQueue $queue): View
    {
        return view('admin.dashboard', [
            'counts' => $queue->counts(),
            'total' => $queue->total(),
            'items' => $queue->items(10),
            'totals' => [
                ['label' => 'Empresas publicadas', 'value' => Business::query()->where('status', BusinessStatus::PUBLISHED)->count(), 'url' => route('admin.businesses.index')],
                ['label' => 'Usuários', 'value' => User::query()->count(), 'url' => route('admin.users.index')],
                ['label' => 'Classificados ativos', 'value' => Classified::query()->where('status', ClassifiedStatus::PUBLISHED)->count(), 'url' => route('admin.classifieds.index', ['status' => ClassifiedStatus::PUBLISHED->value])],
                ['label' => 'Eventos futuros', 'value' => Event::query()->where('starts_at', '>=', now())->count(), 'url' => route('admin.events.index')],
            ],
        ]);
    }
}
