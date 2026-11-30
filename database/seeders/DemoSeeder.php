<?php

namespace Database\Seeders;

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessPostStatus;
use App\Enums\BusinessPostType;
use App\Enums\BusinessStatus;
use App\Enums\UserRole;
use App\Models\Business;
use App\Models\BusinessClaim;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DemoSeeder extends Seeder
{
    private const CENTER_LAT = -23.1013;

    private const CENTER_LON = -46.7286;

    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('DemoSeeder cria dados fictícios e não pode rodar em produção.');
        }

        $this->call(CategorySeeder::class);

        $users = $this->seedUsers();
        $businesses = $this->seedBusinesses();

        $this->seedOwnership($businesses, $users);
        $this->seedPosts($businesses);
        $this->seedPendingClaims($businesses, $users);
        $this->seedRegistrations($users);
    }

    /**
     * @return array<string, User>
     */
    private function seedUsers(): array
    {
        $people = [
            'ana' => 'Ana Paula Ferreira',
            'carlos' => 'Carlos Eduardo Lima',
            'mariana' => 'Mariana Souza',
            'roberto' => 'Roberto Almeida',
            'juliana' => 'Juliana Costa',
            'pedro' => 'Pedro Henrique Rocha',
            'fernanda' => 'Fernanda Ribeiro',
            'lucas' => 'Lucas Martins',
        ];

        $users = [];

        foreach ($people as $key => $name) {
            $user = User::query()->updateOrCreate(
                ['email' => "{$key}@exemplo.com"],
                ['name' => $name, 'password' => Hash::make('password')],
            );
            $user->forceFill(['email_verified_at' => $user->email_verified_at ?? now()])->save();
            $users[$key] = $user;
        }

        return $users;
    }

    /**
     * @return array<string, Business>
     */
    private function seedBusinesses(): array
    {
        $rows = [
            ['padaria-pao-dourado', 'Padaria Pão Dourado', 'padarias', 'Centro', 'Rua Coronel João Leme, 120', 'Pães artesanais saindo do forno o dia todo, café da manhã completo e encomendas de bolos e salgados para festas.', "Seg a Sáb: 6h às 20h\nDom: 6h às 13h"],
            ['padaria-santa-rita', 'Panificadora Santa Rita', 'padarias', 'Vila Primavera', 'Av. Antônio Nicolau, 455', 'Tradição de bairro desde 1998. Pão francês, frios fatiados na hora e sonho de creme famoso.', 'Todos os dias: 6h às 21h'],
            ['restaurante-sabor-da-roca', 'Restaurante Sabor da Roça', 'restaurantes', 'Maracanã', 'Estrada Municipal do Maracanã, km 3', 'Comida caseira no fogão a lenha, buffet por quilo no almoço e feijoada aos sábados.', 'Ter a Dom: 11h às 15h'],
            ['cantina-nonna-lucia', 'Cantina Nonna Lúcia', 'restaurantes', 'Centro', 'Rua XV de Novembro, 88', 'Massas frescas, molhos da casa e vinhos selecionados. Ambiente familiar para o jantar.', "Qua a Sáb: 18h às 23h\nDom: 12h às 16h"],
            ['pizzaria-forno-a-lenha', 'Pizzaria Forno a Lenha Jarinu', 'restaurantes', 'Jardim Sabiá', 'Rua das Hortênsias, 310', 'Pizzas de massa fina assadas na lenha. Delivery para toda a cidade.', 'Todos os dias: 18h às 23h30'],
            ['lanchonete-ponto-certo', 'Lanchonete Ponto Certo', 'alimentacao', 'Centro', 'Praça da Matriz, 15', 'Lanches, porções e sucos naturais. Ponto de encontro de quem passa pela praça.', 'Seg a Sáb: 8h às 22h'],
            ['cafe-da-serra', 'Café da Serra', 'alimentacao', 'Campo Largo', 'Rua do Café, 42', 'Cafeteria com grãos especiais da região, tortas caseiras e espaço para trabalhar.', 'Ter a Dom: 9h às 19h'],
            ['mercado-bom-preco', 'Mercado Bom Preço', 'mercados', 'Vila Primavera', 'Av. Antônio Nicolau, 1020', 'Supermercado de bairro com açougue, hortifrúti fresco e entrega em domicílio.', "Seg a Sáb: 7h às 21h\nDom: 7h às 13h"],
            ['hortifruti-chacara-verde', 'Hortifrúti Chácara Verde', 'mercados', 'Pitangal', 'Estrada do Pitangal, 870', 'Frutas, verduras e legumes colhidos direto das chácaras de Jarinu.', 'Seg a Sáb: 7h às 18h'],
            ['farmacia-saude-total', 'Farmácia Saúde Total', 'farmacias', 'Centro', 'Rua Coronel João Leme, 301', 'Medicamentos, perfumaria e aferição de pressão. Entregamos na cidade.', 'Todos os dias: 7h às 22h'],
            ['drogaria-vida', 'Drogaria Vida', 'farmacias', 'Jardim Sabiá', 'Rua das Margaridas, 55', 'Genéricos com desconto, manipulação sob encomenda e atendimento farmacêutico.', 'Seg a Sáb: 8h às 20h'],
            ['clinica-bem-estar', 'Clínica Bem-Estar', 'saude', 'Centro', 'Rua Santo Antônio, 210', 'Clínica geral, pediatria, ginecologia e exames laboratoriais com convênios.', "Seg a Sex: 7h às 19h\nSáb: 7h às 12h"],
            ['odonto-sorriso', 'Odonto Sorriso Jarinu', 'saude', 'Vila Primavera', 'Av. Antônio Nicolau, 690, sala 4', 'Ortodontia, implantes e clareamento. Atendimento infantil com hora marcada.', 'Seg a Sex: 8h às 18h'],
            ['auto-center-jarinu', 'Auto Center Jarinu', 'automotivo', 'Maracanã', 'Rod. Edgard Máximo Zambotto, km 52', 'Mecânica geral, suspensão, freios, alinhamento e balanceamento.', "Seg a Sex: 8h às 18h\nSáb: 8h às 12h"],
            ['borracharia-do-ze', 'Borracharia do Zé', 'automotivo', 'Campo Largo', 'Estrada do Campo Largo, 1500', 'Conserto de pneus, troca de óleo e socorro 24 horas.', 'Todos os dias: 24h'],
            ['escola-pequeno-saber', 'Escola Pequeno Saber', 'educacao', 'Jardim Sabiá', 'Rua dos Ipês, 400', 'Educação infantil e ensino fundamental I em período integral.', 'Seg a Sex: 7h às 18h'],
            ['ingles-jarinu', 'Inglês em Jarinu', 'educacao', 'Centro', 'Rua XV de Novembro, 230, 1º andar', 'Cursos de inglês para crianças, adolescentes e adultos, presencial e online.', "Seg a Sex: 8h às 21h\nSáb: 8h às 13h"],
            ['studio-bella', 'Studio Bella Cabelos', 'beleza-e-estetica', 'Centro', 'Rua Santo Antônio, 45', 'Corte, coloração, escova e tratamentos capilares. Agendamento pelo WhatsApp.', 'Ter a Sáb: 9h às 19h'],
            ['barbearia-navalha', 'Barbearia Navalha de Ouro', 'beleza-e-estetica', 'Vila Primavera', 'Rua das Acácias, 12', 'Corte masculino, barba na toalha quente e sinuca enquanto espera.', 'Ter a Sáb: 9h às 20h'],
            ['boutique-flor-de-lis', 'Boutique Flor de Lis', 'moda-e-acessorios', 'Centro', 'Rua Coronel João Leme, 77', 'Moda feminina, acessórios e bolsas. Novidades toda semana.', 'Seg a Sáb: 9h às 19h'],
            ['pet-shop-amigo-fiel', 'Pet Shop Amigo Fiel', 'pet-shop', 'Jardim Sabiá', 'Rua das Hortênsias, 120', 'Banho e tosa, rações, acessórios e clínica veterinária.', 'Seg a Sáb: 8h às 19h'],
            ['casa-do-construtor', 'Casa do Construtor Jarinu', 'construcao-e-reforma', 'Maracanã', 'Rod. Edgard Máximo Zambotto, km 51', 'Materiais de construção, ferragens, tintas e entrega rápida na obra.', "Seg a Sex: 7h às 18h\nSáb: 7h às 13h"],
            ['eletrica-luz-forte', 'Elétrica Luz Forte', 'construcao-e-reforma', 'Centro', 'Rua São José, 340', 'Materiais elétricos, iluminação e serviços de instalação residencial.', 'Seg a Sáb: 8h às 18h'],
            ['imobiliaria-terra-boa', 'Imobiliária Terra Boa', 'imobiliarias', 'Centro', 'Praça da Matriz, 60', 'Compra, venda e locação de casas, chácaras e terrenos em Jarinu e região.', "Seg a Sex: 9h às 18h\nSáb: 9h às 13h"],
            ['contabilidade-exata', 'Contabilidade Exata', 'servicos', 'Centro', 'Rua XV de Novembro, 150, sala 2', 'Abertura de empresas, MEI, imposto de renda e departamento pessoal.', 'Seg a Sex: 8h às 17h30'],
            ['lavanderia-limpa-tudo', 'Lavanderia Limpa Tudo', 'servicos', 'Vila Primavera', 'Rua das Acácias, 98', 'Lavagem de roupas, edredons e tapetes com coleta e entrega.', "Seg a Sex: 8h às 18h\nSáb: 8h às 12h"],
            ['pesqueiro-recanto-do-lago', 'Pesqueiro Recanto do Lago', 'lazer', 'Pitangal', 'Estrada do Pitangal, km 4', 'Pesca esportiva, restaurante com peixe na hora e área para crianças.', 'Qui a Dom: 7h às 18h'],
            ['haras-vale-verde', 'Haras Vale Verde', 'lazer', 'Campo Largo', 'Estrada do Campo Largo, km 6', 'Passeios a cavalo, aulas de equitação e day use para famílias.', 'Sáb e Dom: 8h às 17h'],
        ];

        $businesses = [];

        foreach ($rows as $index => [$slug, $name, $categorySlug, $neighborhood, $address, $description, $hours]) {
            $businesses[$slug] = Business::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => Category::query()->where('type', 'guide')->where('slug', $categorySlug)->value('id'),
                    'name' => $name,
                    'description' => $description,
                    'address' => $address,
                    'neighborhood' => $neighborhood,
                    'city' => 'Jarinu',
                    'state' => 'SP',
                    'phone' => sprintf('(11) 4000-%04d', 1000 + $index),
                    'whatsapp' => $index % 3 === 0 ? null : sprintf('(11) 90000-%04d', 1000 + $index),
                    'email' => $index % 2 === 0 ? "contato@{$slug}.exemplo.com" : null,
                    'website' => $index % 4 === 0 ? "https://{$slug}.exemplo.com" : null,
                    'instagram' => $index % 3 === 1 ? "https://instagram.com/{$slug}.exemplo" : null,
                    'opening_hours' => $hours,
                    'latitude' => self::CENTER_LAT + (($index * 37) % 60 - 30) / 1000,
                    'longitude' => self::CENTER_LON + (($index * 53) % 60 - 30) / 1000,
                    'status' => BusinessStatus::PUBLISHED,
                ],
            );
        }

        return $businesses;
    }

    /**
     * @param  array<string, Business>  $businesses
     * @param  array<string, User>  $users
     */
    private function seedOwnership(array $businesses, array $users): void
    {
        $owners = [
            'padaria-pao-dourado' => 'ana',
            'cantina-nonna-lucia' => 'carlos',
            'farmacia-saude-total' => 'mariana',
            'studio-bella' => 'juliana',
            'pet-shop-amigo-fiel' => 'juliana',
            'auto-center-jarinu' => 'roberto',
            'cafe-da-serra' => 'pedro',
        ];

        foreach ($owners as $slug => $userKey) {
            $business = $businesses[$slug];
            $user = $users[$userKey];

            $business->update(['is_claimed' => true]);
            $business->responsibles()->syncWithoutDetaching([$user->id => ['role' => 'owner']]);

            BusinessClaim::query()->updateOrCreate(
                ['business_id' => $business->id, 'user_id' => $user->id],
                [
                    'responsible_name' => $user->name,
                    'responsible_email' => $user->email,
                    'responsible_phone' => '(11) 90000-0000',
                    'proof' => 'Contrato social e CNPJ enviados (dados fictícios).',
                    'status' => BusinessClaimStatus::APPROVED,
                    'is_new_business' => false,
                    'reviewed_by' => $this->reviewerId(),
                    'reviewed_at' => now()->subDays(10),
                    'review_notes' => 'Documentação conferida.',
                ],
            );
        }
    }

    /**
     * @param  array<string, Business>  $businesses
     */
    private function seedPosts(array $businesses): void
    {
        $posts = [
            ['padaria-pao-dourado', BusinessPostType::PROMOTION, 'Café da manhã em dobro às quartas', 'Toda quarta-feira, na compra de um café da manhã completo, o segundo sai pela metade do preço. Válido até o fim do mês.', 2],
            ['padaria-pao-dourado', BusinessPostType::NEWS, 'Chegou o panetone artesanal', 'Nossa linha de Natal já está disponível: panetone de frutas, chocotone e versão sem lactose. Faça sua encomenda.', 6],
            ['cantina-nonna-lucia', BusinessPostType::NOTICE, 'Fechados para reforma no feriado', 'Vamos aproveitar o feriado para renovar a cozinha. Voltamos com horário normal no sábado seguinte.', 4],
            ['cantina-nonna-lucia', BusinessPostType::NEWS, 'Noite do risoto', 'Toda quinta temos um risoto especial da casa. Reserve sua mesa pelo telefone.', 12],
            ['farmacia-saude-total', BusinessPostType::NOTICE, 'Campanha de vacinação contra a gripe', 'Aplicação de vacina da gripe sem agendamento, de segunda a sexta, das 9h às 17h.', 3],
            ['studio-bella', BusinessPostType::PROMOTION, 'Semana da hidratação', 'Hidratação profunda com 30% de desconto para agendamentos feitos nesta semana.', 1],
            ['pet-shop-amigo-fiel', BusinessPostType::PROMOTION, 'Banho e tosa: o 5º é grátis', 'Cartão fidelidade de banho e tosa: a cada quatro banhos, o quinto é por nossa conta.', 8],
            ['auto-center-jarinu', BusinessPostType::NEWS, 'Revisão para viagem de fim de ano', 'Check-up de 30 itens com preço fechado. Viaje com tranquilidade.', 5],
            ['cafe-da-serra', BusinessPostType::NEWS, 'Novo grão do mês: Serra da Mantiqueira', 'Torra média com notas de caramelo e frutas amarelas. Disponível no coado e em pacotes de 250g.', 2],
        ];

        foreach ($posts as [$slug, $type, $title, $body, $daysAgo]) {
            $business = $businesses[$slug];

            $business->posts()->updateOrCreate(
                ['title' => $title],
                [
                    'user_id' => $business->responsibles()->value('users.id'),
                    'body' => $body,
                    'type' => $type,
                    'status' => BusinessPostStatus::PUBLISHED,
                    'published_at' => now()->subDays($daysAgo),
                ],
            );
        }
    }

    /**
     * @param  array<string, Business>  $businesses
     * @param  array<string, User>  $users
     */
    private function seedPendingClaims(array $businesses, array $users): void
    {
        $claims = [
            ['mercado-bom-preco', 'fernanda', 'Sou sócia do mercado desde 2015. Posso enviar o cartão CNPJ.'],
            ['imobiliaria-terra-boa', 'lucas', 'CRECI ativo em meu nome e contrato da sala comercial.'],
            ['imobiliaria-terra-boa', 'pedro', 'Trabalho na imobiliária e gostaria de gerenciar o perfil.'],
        ];

        foreach ($claims as [$slug, $userKey, $proof]) {
            $user = $users[$userKey];

            BusinessClaim::query()->updateOrCreate(
                ['business_id' => $businesses[$slug]->id, 'user_id' => $user->id],
                [
                    'responsible_name' => $user->name,
                    'responsible_email' => $user->email,
                    'responsible_phone' => '(11) 90000-1111',
                    'proof' => $proof,
                    'message' => 'Os dados de telefone estão desatualizados.',
                    'status' => BusinessClaimStatus::PENDING,
                    'is_new_business' => false,
                ],
            );
        }
    }

    /**
     * @param  array<string, User>  $users
     */
    private function seedRegistrations(array $users): void
    {
        $registrations = [
            ['doceria-mel-de-jarinu', 'Doceria Mel de Jarinu', 'alimentacao', 'Jardim Sabiá', 'Bolos de pote, brigadeiros gourmet e doces para festas por encomenda.', 'fernanda', BusinessStatus::DRAFT, BusinessClaimStatus::PENDING, null],
            ['academia-corpo-em-forma', 'Academia Corpo em Forma', 'lazer', 'Centro', 'Musculação, funcional e aulas de dança.', 'lucas', BusinessStatus::DRAFT, BusinessClaimStatus::PENDING, null],
            ['loja-teste-123', 'Loja Teste 123', 'outros', null, 'teste', 'roberto', BusinessStatus::REJECTED, BusinessClaimStatus::REJECTED, 'Cadastro sem comprovação e com dados de teste.'],
        ];

        foreach ($registrations as [$slug, $name, $categorySlug, $neighborhood, $description, $userKey, $businessStatus, $claimStatus, $notes]) {
            $user = $users[$userKey];

            $business = Business::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => Category::query()->where('type', 'guide')->where('slug', $categorySlug)->value('id'),
                    'name' => $name,
                    'description' => $description,
                    'neighborhood' => $neighborhood,
                    'city' => 'Jarinu',
                    'state' => 'SP',
                    'status' => $businessStatus,
                    'is_claimed' => false,
                ],
            );

            BusinessClaim::query()->updateOrCreate(
                ['business_id' => $business->id, 'user_id' => $user->id],
                [
                    'responsible_name' => $user->name,
                    'responsible_email' => $user->email,
                    'responsible_phone' => '(11) 90000-2222',
                    'proof' => 'MEI em nome do responsável (dado fictício).',
                    'status' => $claimStatus,
                    'is_new_business' => true,
                    'reviewed_by' => $notes ? $this->reviewerId() : null,
                    'reviewed_at' => $notes ? now()->subDays(2) : null,
                    'review_notes' => $notes,
                ],
            );
        }
    }

    private function reviewerId(): ?int
    {
        return User::query()->where('role', UserRole::SUPER_ADMIN)->value('id');
    }
}
