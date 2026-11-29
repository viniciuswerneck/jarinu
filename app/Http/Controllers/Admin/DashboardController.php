<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Usuários', 'value' => 0, 'description' => 'Contas registradas no portal'],
                ['label' => 'Empresas', 'value' => 0, 'description' => 'Perfis no guia comercial'],
                ['label' => 'Classificados', 'value' => 0, 'description' => 'Anúncios da comunidade'],
                ['label' => 'Eventos', 'value' => 0, 'description' => 'Itens na agenda da cidade'],
            ],
        ]);
    }
}
