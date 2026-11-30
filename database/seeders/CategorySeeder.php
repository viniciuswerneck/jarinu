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
            'Hospedagem',
            'Indústria',
            'Lojas e Presentes',
            'Sítios e Chácaras',
            'Associações e Entidades',
            'Outros',
        ];

        $classifiedCategories = [
            'Eletrônicos',
            'Celulares',
            'Móveis',
            'Eletrodomésticos',
            'Veículos',
            'Roupas e Calçados',
            'Infantil',
            'Esporte e Lazer',
            'Ferramentas',
            'Animais e Acessórios',
            'Casa e Jardim',
            'Outros',
        ];

        $eventCategories = [
            'Festas',
            'Cultura',
            'Esportes',
            'Comunidade',
            'Religioso',
            'Feiras',
            'Outros',
        ];

        foreach (['guide' => $categories, 'classified' => $classifiedCategories, 'event' => $eventCategories] as $type => $names) {
            foreach ($names as $name) {
                Category::query()->updateOrCreate(
                    ['slug' => str($name)->slug()->toString(), 'type' => $type],
                    ['name' => $name, 'is_active' => true],
                );
            }
        }
    }
}
