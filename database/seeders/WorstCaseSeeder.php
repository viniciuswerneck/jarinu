<?php

namespace Database\Seeders;

use App\Enums\BusinessStatus;
use App\Enums\ClassifiedStatus;
use App\Models\Business;
use App\Models\Category;
use App\Models\Classified;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/**
 * Worst-case but plausible data for visual stress tests. Every record uses the "pior-caso" slug prefix.
 * Remove with: php artisan db:seed --class=WorstCaseSeeder (env WORST_CASE=remove)
 */
class WorstCaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            throw new RuntimeException('WorstCaseSeeder só roda no ambiente local.');
        }

        Business::query()->where('slug', 'like', 'pior-caso%')->delete();
        Classified::query()->where('slug', 'like', 'pior-caso%')->get()->each->delete();
        Event::query()->where('slug', 'like', 'pior-caso%')->delete();

        if (env('WORST_CASE') === 'remove') {
            return;
        }

        $seller = User::query()->updateOrCreate(
            ['email' => 'jo@exemplo.com'],
            ['name' => 'Jo', 'password' => Hash::make('password')],
        );
        $longSeller = User::query()->updateOrCreate(
            ['email' => 'aleksandra.wisniewska-kowalczyk@exemplo.com'],
            ['name' => 'Aleksandra Wiśniewska-Kowalczyk de Albuquerque Figueiredo', 'password' => Hash::make('password')],
        );

        $guide = fn (string $slug) => Category::query()->where('type', 'guide')->where('slug', $slug)->value('id');
        $classified = fn (string $slug) => Category::query()->where('type', 'classified')->where('slug', $slug)->value('id');
        $event = fn (string $slug) => Category::query()->where('type', 'event')->where('slug', $slug)->value('id');

        Business::query()->create([
            'slug' => 'pior-caso-associacao',
            'name' => 'Associação dos Produtores Rurais, Apicultores e Artesãos do Bairro do Pitangal e Região Leste de Jarinu',
            'category_id' => $guide('construcao-e-reforma'),
            'description' => str_repeat('Atendemos produtores da região com assistência técnica, venda de insumos, ferramentas e equipamentos agrícolas. ', 6),
            'address' => 'Estrada Municipal Prefeito Sebastião Rodrigues de Moraes Filho, km 4,5 – Chácara Recanto das Palmeiras',
            'neighborhood' => 'Pitangal de Cima (divisa com Campo Largo)',
            'phone' => '(11) 4016-0000 / (11) 4016-0001',
            'whatsapp' => '11 9 8765-4321',
            'email' => 'atendimento.comercial@associacaoprodutoresruraispitangal.org.br',
            'website' => 'https://www.associacaoprodutoresruraispitangaleregiao.org.br/institucional/quem-somos?utm_source=portal',
            'instagram' => 'https://www.instagram.com/associacao.produtores.rurais.pitangal.oficial/',
            'opening_hours' => "Segunda a sexta: 7h às 11h30 e 13h às 17h\nSábados alternados: 7h às 12h\nFeriados municipais: fechado",
            'status' => BusinessStatus::PUBLISHED,
            'is_claimed' => true,
        ]);

        Business::query()->create([
            'slug' => 'pior-caso-ze',
            'name' => 'Zé',
            'category_id' => null,
            'status' => BusinessStatus::PUBLISHED,
            'is_claimed' => false,
        ]);

        $base = ['city' => 'Jarinu', 'status' => ClassifiedStatus::PUBLISHED, 'published_at' => now()->addMinute(), 'expires_at' => now()->addDays(30)];

        Classified::query()->create([...$base,
            'slug' => 'pior-caso-guarda-roupa',
            'user_id' => $longSeller->id,
            'category_id' => $classified('moveis'),
            'title' => 'Vendo guarda-roupa casal 6 portas 4 gavetas em MDF branco com espelho, pouco uso, desmonto e ajudo a levar até o carro',
            'description' => 'Ótimo estado.',
            'price' => 99999999,
            'neighborhood' => 'Jardim Nova Jarinu – Loteamento Residencial Recanto dos Pássaros',
            'whatsapp' => '+55 (11) 98765-4321',
            'phone' => null,
        ]);

        Classified::query()->create([...$base,
            'slug' => 'pior-caso-mesa',
            'user_id' => $seller->id,
            'category_id' => null,
            'title' => 'Mesa',
            'description' => 'Mesa de centro.',
            'price' => 0.5,
            'neighborhood' => null,
            'whatsapp' => null,
            'phone' => '4016-1234',
        ]);

        Event::query()->create([
            'slug' => 'pior-caso-evento',
            'title' => '1º Encontro Regional de Produtores Rurais, Apicultores, Artesãos e Agricultores Familiares de Jarinu, Atibaia, Campo Limpo Paulista e Jundiaí',
            'category_id' => $event('comunidade'),
            'description' => 'Programação completa no local.',
            'starts_at' => now()->addDays(3)->setTime(8, 0),
            'ends_at' => now()->addDays(5)->setTime(18, 30),
            'location_name' => 'Recinto de Exposições e Eventos Prefeito Antônio Nicolau de Oliveira Santos (Pavilhão Coberto 2)',
            'address' => 'Avenida Antônio Nicolau, s/n – portão lateral pela Rua das Hortênsias',
            'neighborhood' => 'Vila Primavera',
            'price_info' => 'Entrada solidária: 1 kg de alimento não perecível (exceto sal) ou R$ 10 para maiores de 12 anos',
            'organizer' => 'Associação dos Produtores Rurais do Pitangal',
            'is_published' => true,
            'is_featured' => true,
        ]);

        Event::query()->create([
            'slug' => 'pior-caso-missa',
            'title' => 'Missa',
            'category_id' => null,
            'description' => 'Missa.',
            'starts_at' => now()->addDays(4)->setTime(19, 0),
            'ends_at' => null,
            'location_name' => 'Igreja',
            'is_published' => true,
        ]);
    }
}
