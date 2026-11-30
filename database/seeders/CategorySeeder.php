<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Alimentação',
            'Restaurantes',
            'Padarias',
            'Mercados',
            'Farmácias',
            'Saúde',
            'Serviços',
            'Construção e Reforma',
            'Automotivo',
            'Educação',
            'Beleza e Estética',
            'Moda e Acessórios',
            'Pet Shop',
            'Imobiliárias',
            'Profissionais',
            'Lazer',
            'Outros',
        ];

        foreach ($categories as $name) {
            $slug = str($name)->slug()->toString();
            Category::query()->updateOrCreate(
                ['slug' => $slug, 'type' => 'guide'],
                ['name' => $name, 'is_active' => true],
            );
        }
    }
}
