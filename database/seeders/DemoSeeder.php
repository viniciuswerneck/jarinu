<?php

namespace Database\Seeders;

use App\Enums\BusinessClaimStatus;
use App\Enums\BusinessPostStatus;
use App\Enums\BusinessPostType;
use App\Enums\BusinessStatus;
use App\Enums\ClassifiedStatus;
use App\Enums\UserRole;
use App\Models\Business;
use App\Models\BusinessClaim;
use App\Models\Category;
use App\Models\Classified;
use App\Models\ClassifiedImage;
use App\Models\Event;
use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
        $this->seedClassifieds($users);
        $this->seedEvents();
        $this->seedPages();
        $this->refreshPlaceholderImages();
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

    /**
     * @param  array<string, User>  $users
     */
    private function seedClassifieds(array $users): void
    {
        $rows = [
            ['bicicleta-aro-29', 'Bicicleta aro 29 Shimano 21 marchas', 'esporte-e-lazer', 1350.00, 'mariana', 'Centro', 'Bicicleta com quadro de alumínio, freio a disco e pneus novos. Pouco uso, revisada no mês passado.', ClassifiedStatus::PUBLISHED, 1, 2],
            ['sofa-retratil-3-lugares', 'Sofá retrátil e reclinável 3 lugares', 'moveis', 1800.00, 'ana', 'Jardim Sabiá', 'Sofá cinza em suede, 2,10 m, retrátil e reclinável. Sem rasgos nem manchas. Retirar no local.', ClassifiedStatus::PUBLISHED, 3, 3],
            ['iphone-12-128gb', 'iPhone 12 128 GB azul', 'celulares', 2400.00, 'lucas', 'Vila Primavera', 'Bateria em 86%, sem trincos, acompanha capinha e película. Motivo: troquei de aparelho.', ClassifiedStatus::PUBLISHED, 2, 1],
            ['geladeira-frost-free', 'Geladeira frost free 375 litros', 'eletrodomesticos', 1500.00, 'roberto', 'Maracanã', 'Funcionando perfeitamente, cor branca, 6 anos de uso. Ajudo a carregar.', ClassifiedStatus::PUBLISHED, 5, 2],
            ['gol-2012-completo', 'VW Gol 1.0 2012 completo', 'veiculos', 28900.00, 'carlos', 'Centro', 'Ar, direção, vidros e travas elétricas. IPVA 2026 pago, pneus em bom estado, 142 mil km.', ClassifiedStatus::PUBLISHED, 4, 3],
            ['carrinho-de-bebe', 'Carrinho de bebê com bebê conforto', 'infantil', 450.00, 'juliana', 'Campo Largo', 'Travel system completo, dobrável, com capa de chuva. Usado por um ano.', ClassifiedStatus::PUBLISHED, 6, 2],
            ['furadeira-de-impacto', 'Furadeira de impacto 650W com maleta', 'ferramentas', 180.00, 'pedro', 'Pitangal', 'Acompanha jogo de brocas para madeira, metal e concreto. 220V.', ClassifiedStatus::PUBLISHED, 8, 1],
            ['filhotes-de-calopsita', 'Filhotes de calopsita mansos', 'animais-e-acessorios', null, 'fernanda', 'Jardim Sabiá', 'Filhotes criados no papinha, já comendo sozinhos. Valor a combinar conforme a mutação.', ClassifiedStatus::PUBLISHED, 2, 1],
            ['mesa-de-jantar-6-cadeiras', 'Mesa de jantar com 6 cadeiras', 'moveis', 950.00, 'mariana', 'Centro', 'Mesa de madeira maciça 1,60 m com tampo de vidro e seis cadeiras estofadas.', ClassifiedStatus::PUBLISHED, 27, 2],
            ['vestido-de-festa', 'Vestidos de festa tamanho M', 'roupas-e-calcados', 120.00, 'juliana', 'Vila Primavera', 'Três vestidos usados uma vez cada. Preço por unidade. Fotos de todos no anúncio.', ClassifiedStatus::PUBLISHED, 10, 2],
            ['notebook-i5', 'Notebook Core i5 8 GB SSD 256', 'eletronicos', 1900.00, 'lucas', 'Centro', 'Ótimo para estudo e trabalho. Bateria segura umas 4 horas. Acompanha carregador original.', ClassifiedStatus::PENDING, null, 2],
            ['mudas-de-jabuticaba', 'Mudas de jabuticaba e pitanga', 'casa-e-jardim', 35.00, 'pedro', 'Pitangal', 'Mudas com 60 cm, prontas para o plantio. Preço por muda.', ClassifiedStatus::PENDING, null, 1],
            ['tenis-replica', 'Tênis de marca primeira linha', 'roupas-e-calcados', 99.00, 'roberto', 'Centro', 'Tênis importados, vários números.', ClassifiedStatus::REJECTED, null, 0],
            ['videogame-ps4', 'PlayStation 4 com dois controles', 'eletronicos', 1300.00, 'carlos', 'Maracanã', 'Console com HD de 1 TB, dois controles e três jogos.', ClassifiedStatus::CLOSED, 15, 1],
        ];

        foreach ($rows as $index => [$slug, $title, $categorySlug, $price, $userKey, $neighborhood, $description, $status, $daysAgo, $imageCount]) {
            $published = $daysAgo !== null;

            $classified = Classified::query()->updateOrCreate(
                ['slug' => "demo-{$slug}"],
                [
                    'user_id' => $users[$userKey]->id,
                    'category_id' => Category::query()->where('type', 'classified')->where('slug', $categorySlug)->value('id'),
                    'title' => $title,
                    'description' => $description,
                    'price' => $price,
                    'neighborhood' => $neighborhood,
                    'city' => 'Jarinu',
                    'whatsapp' => sprintf('(11) 90000-%04d', 3000 + $index),
                    'phone' => $index % 3 === 0 ? sprintf('(11) 4000-%04d', 3000 + $index) : null,
                    'status' => $status,
                    'reviewed_by' => $status === ClassifiedStatus::PENDING ? null : $this->reviewerId(),
                    'reviewed_at' => $status === ClassifiedStatus::PENDING ? null : now()->subDays($daysAgo ?? 1),
                    'review_notes' => $status === ClassifiedStatus::REJECTED ? 'Anúncios de réplicas ou produtos falsificados não são permitidos.' : null,
                    'published_at' => $published ? now()->subDays($daysAgo) : null,
                    'expires_at' => $published ? now()->subDays($daysAgo)->addDays(Classified::LIFETIME_DAYS) : null,
                ],
            );

            if ($imageCount > 0 && $classified->images()->doesntExist()) {
                foreach (range(1, $imageCount) as $position) {
                    $classified->images()->create([
                        'path' => $this->placeholderImage("classifieds/{$classified->id}/demo-{$position}.jpg", $title, $index + $position),
                        'position' => $position,
                    ]);
                }
            }
        }
    }

    private function seedEvents(): void
    {
        $rows = [
            ['festa-do-morango', 'Festa do Morango de Jarinu', 'festas', 12, 10, 22, 2, 'Recinto de Exposições', 'Av. Antônio Nicolau, s/n', 'Vila Primavera', 'Entrada gratuita', 'Associação dos Produtores Rurais', 'Barracas com doces e pratos de morango, feira de produtores, shows regionais à noite e parque para as crianças. Estacionamento no local.', true],
            ['feira-do-produtor', 'Feira do Produtor Rural', 'feiras', 2, 7, 12, 0, 'Praça da Matriz', null, 'Centro', 'Gratuito', 'Secretaria de Agricultura', 'Frutas, verduras, queijos, mel e artesanato direto de quem produz em Jarinu. Toda primeira quinta do mês.', false],
            ['corrida-rustica', 'Corrida Rústica 5K e 10K', 'esportes', 20, 7, 11, 0, 'Estrada do Campo Largo', 'Largada em frente à escola municipal', 'Campo Largo', 'Inscrição R$ 60', 'Clube de Corredores de Jarinu', 'Percursos de 5 e 10 km em estrada de terra com muito verde. Kit com camiseta e medalha para todos os concluintes.', true],
            ['concerto-de-natal', 'Concerto de Natal da Banda Municipal', 'cultura', 25, 20, 22, 0, 'Igreja Matriz', 'Praça da Matriz', 'Centro', 'Gratuito', 'Banda Municipal', 'Repertório natalino com a Banda Municipal e o coral infantil. Chegue cedo para garantir lugar.', false],
            ['mutirao-limpeza-rio', 'Mutirão de limpeza do Ribeirão', 'comunidade', 9, 8, 12, 0, 'Ponte do Pitangal', 'Estrada do Pitangal, km 2', 'Pitangal', 'Participação livre', 'Coletivo Jarinu Verde', 'Traga luvas, boné e garrafa de água. Os sacos e o café da manhã são por conta da organização.', false],
            ['quermesse-santo-antonio', 'Quermesse de Santo Antônio', 'religioso', 33, 18, 23, 2, 'Salão Paroquial', 'Rua Santo Antônio, 300', 'Centro', 'Entrada gratuita', 'Paróquia Nossa Senhora do Carmo', 'Comidas típicas, bingo, correio elegante e quadrilha. Renda revertida para as obras sociais da paróquia.', false],
            ['oficina-de-ceramica', 'Oficina de cerâmica para iniciantes', 'cultura', 5, 14, 17, 0, 'Casa de Cultura', 'Rua XV de Novembro, 410', 'Centro', 'R$ 40 (material incluso)', 'Ateliê Barro Bom', 'Aprenda as técnicas básicas de modelagem e leve sua peça para casa. Vagas limitadas, inscrição pelo telefone.', false],
            ['torneio-de-futsal', 'Torneio de Futsal dos Bairros', 'esportes', 45, 9, 18, 6, 'Ginásio Municipal', 'Rua dos Esportes, 50', 'Jardim Sabiá', 'Gratuito para o público', 'Secretaria de Esportes', 'Times de todos os bairros disputam o troféu. Jogos aos sábados e domingos ao longo de uma semana.', false],
            ['festa-junina-escola', 'Festa Junina da Escola Pequeno Saber', 'festas', -20, 15, 21, 0, 'Escola Pequeno Saber', 'Rua dos Ipês, 400', 'Jardim Sabiá', 'Entrada gratuita', 'Escola Pequeno Saber', 'Apresentações das turmas, barracas e muita pipoca. Evento aberto à comunidade.', false],
            ['encontro-de-carros-antigos', 'Encontro de Carros Antigos', 'outros', -45, 9, 16, 0, 'Praça da Matriz', null, 'Centro', 'Gratuito', 'Clube do Fusca de Jarinu', 'Exposição de carros clássicos, food trucks e música dos anos 60.', false],
        ];

        foreach ($rows as $index => [$slug, $title, $categorySlug, $inDays, $startHour, $endHour, $extraDays, $location, $address, $neighborhood, $price, $organizer, $description, $featured]) {
            $startsAt = now()->startOfDay()->addDays($inDays)->setTime($startHour, 0);

            $event = Event::query()->updateOrCreate(
                ['slug' => "demo-{$slug}"],
                [
                    'category_id' => Category::query()->where('type', 'event')->where('slug', $categorySlug)->value('id'),
                    'created_by' => $this->reviewerId(),
                    'title' => $title,
                    'description' => $description,
                    'starts_at' => $startsAt,
                    'ends_at' => $startsAt->copy()->addDays($extraDays)->setTime($endHour, 0),
                    'location_name' => $location,
                    'address' => $address,
                    'neighborhood' => $neighborhood,
                    'price_info' => $price,
                    'organizer' => $organizer,
                    'contact' => sprintf('(11) 4000-%04d', 5000 + $index),
                    'is_published' => true,
                    'is_featured' => $featured,
                ],
            );

            if (! $event->image_path) {
                $event->update(['image_path' => $this->placeholderImage("events/{$event->id}/demo.jpg", $title, $index + 2)]);
            }
        }
    }

    private function seedPages(): void
    {
        $pages = [
            [Page::SECTION_HISTORY, 'origem-de-jarinu', 'A origem de Jarinu', 'Dos primeiros caminhos de tropeiros à formação do povoado.', 1, true, <<<'MD'
> **Texto de exemplo.** Este conteúdo é fictício e serve apenas para visualizar o layout. Substitua pelo texto oficial no painel administrativo.

## Os primeiros caminhos

Antes de existir a cidade, a região era cortada por trilhas usadas por tropeiros que levavam mercadorias entre o interior e o litoral. Os pousos ao longo dessas trilhas reuniam pequenas roças, capelas e as primeiras famílias.

## O povoado

Com o tempo, o comércio em torno da capela deu origem a um povoado. As festas religiosas e as feiras de produtores eram os momentos em que toda a vizinhança se encontrava.

- Primeiras famílias e propriedades rurais
- Construção da capela
- Abertura das estradas que ligam os bairros

## Emancipação

A conquista da autonomia política marcou o início de uma nova fase, com escolas, posto de saúde e a organização dos bairros que conhecemos hoje.
MD],
            [Page::SECTION_HISTORY, 'marcos-historicos', 'Marcos históricos', 'Datas e acontecimentos que ajudaram a construir a cidade.', 2, true, <<<'MD'
> **Texto de exemplo.** Este conteúdo é fictício e serve apenas para visualizar o layout. Substitua pelo texto oficial no painel administrativo.

## Linha do tempo

1. **Século XIX** — pousos de tropeiros e primeiras propriedades rurais.
2. **Início do século XX** — crescimento do povoado em torno da igreja.
3. **Meados do século XX** — chegada da energia elétrica e das primeiras linhas de ônibus.
4. **Emancipação** — instalação do município e da primeira Câmara.
5. **Anos 2000** — crescimento das chácaras e do turismo rural.
MD],
            [Page::SECTION_HISTORY, 'pontos-culturais', 'Pontos culturais e de memória', 'Lugares que guardam a memória e a cultura da cidade.', 3, true, <<<'MD'
> **Texto de exemplo.** Este conteúdo é fictício e serve apenas para visualizar o layout. Substitua pelo texto oficial no painel administrativo.

## Igreja Matriz

Ponto de encontro da comunidade há gerações, palco das principais festas religiosas da cidade.

## Praça da Matriz

O coração do centro: feiras, apresentações da Banda Municipal e encontros de fim de semana.

## Estradas rurais

Os caminhos entre os bairros rurais preservam paisagens, capelas e casarões antigos que contam a história do campo.

> Tem fotos antigas ou histórias da família para compartilhar? Fale com a equipe do portal.
MD],
            [Page::SECTION_INSTITUTIONAL, 'sobre', 'Sobre o portal', 'O que é o Portal de Jarinu e como ele funciona.', 1, true, <<<'MD'
O **Portal de Jarinu** reúne em um só lugar o guia de comércios e serviços, a agenda de eventos, os classificados da comunidade e a história da cidade.

## Como funciona

- **Guia:** parte dos dados vem do OpenStreetMap. Empresas podem reivindicar o próprio perfil para mantê-lo atualizado.
- **Classificados:** qualquer pessoa cadastrada pode anunciar. Todo anúncio passa por análise antes de ser publicado.
- **Agenda:** os eventos são conferidos e publicados pela equipe do portal.

O contato entre as pessoas é sempre direto, por WhatsApp ou telefone. O portal não intermedeia negociações.
MD],
            [Page::SECTION_INSTITUTIONAL, 'termos-de-uso', 'Termos de uso', 'Regras para usar o portal e publicar conteúdo.', 2, true, <<<'MD'
> **Modelo para revisão.** Este texto é um ponto de partida e deve ser revisado (inclusive juridicamente) antes do lançamento.

## Cadastro

Para publicar classificados ou gerenciar uma empresa é preciso ter uma conta com dados verdadeiros. Você é responsável pelas atividades feitas com a sua conta.

## Conteúdo publicado

- É proibido anunciar produtos ilegais, falsificados, armas, medicamentos controlados e animais silvestres.
- Fotos e descrições devem corresponder ao que está sendo anunciado.
- O portal pode recusar, retirar do ar ou excluir conteúdos que descumpram estas regras.

## Responsabilidade

As negociações acontecem diretamente entre as pessoas. O portal não garante produtos, serviços ou pagamentos.
MD],
            [Page::SECTION_INSTITUTIONAL, 'privacidade', 'Política de privacidade', 'Quais dados coletamos e como eles são usados.', 3, true, <<<'MD'
> **Modelo para revisão.** Este texto é um ponto de partida e deve ser revisado (inclusive juridicamente) antes do lançamento.

## Dados que coletamos

- Nome, e-mail e senha (armazenada de forma criptografada) para criar a conta.
- Telefone e WhatsApp que você decide exibir em anúncios ou no perfil da empresa.
- Informações de comprovação enviadas em reivindicações de empresa, vistas apenas pela administração.

## Como usamos

Os dados servem para operar o portal, moderar conteúdo e permitir que interessados entrem em contato com você. Não vendemos dados pessoais.

## Seus direitos (LGPD)

Você pode editar ou excluir sua conta a qualquer momento em **Meu perfil**. Para outras solicitações, fale com a equipe do portal.
MD],
        ];

        foreach ($pages as $index => [$section, $slug, $title, $summary, $position, $published, $body]) {
            $page = Page::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'section' => $section,
                    'title' => $title,
                    'summary' => $summary,
                    'body' => $body,
                    'position' => $position,
                    'is_published' => $published,
                    'updated_by' => $this->reviewerId(),
                ],
            );

            if ($section === Page::SECTION_HISTORY && ! $page->cover_image_path) {
                $page->update(['cover_image_path' => $this->placeholderImage("pages/{$page->id}/demo.jpg", $title, $index + 4)]);
            }
        }
    }

    private function placeholderImage(string $path, string $label, int $seed): string
    {
        $palettes = [
            ['#fdefc9', '#fef9ec', '#f2b33d', '#ade0bf', '#4fb076', '#1f7a4d'],
            ['#f6c9b6', '#fdf4f0', '#e8921a', '#efa585', '#d9643a', '#853425'],
            ['#ccfbf1', '#f0fdfa', '#f2b33d', '#5eead4', '#0d9488', '#134e4a'],
            ['#ede9fe', '#faf5ff', '#fadd8f', '#c4b5fd', '#7c3aed', '#4c1d95'],
            ['#e0f2fe', '#f0f9ff', '#f7c655', '#7dd3fc', '#0284c7', '#0c4a6e'],
            ['#ffe4e6', '#fff1f2', '#f2b33d', '#fda4af', '#e11d48', '#881337'],
        ];
        $colors = $palettes[$seed % count($palettes)];
        $rgb = fn (string $hex) => array_map('hexdec', str_split(ltrim($hex, '#'), 2));

        $width = 800;
        $height = 600;
        $image = imagecreatetruecolor($width, $height);
        imageantialias($image, true);

        [$r1, $g1, $b1] = $rgb($colors[0]);
        [$r2, $g2, $b2] = $rgb($colors[1]);
        for ($y = 0; $y < $height; $y++) {
            $t = $y / $height;
            imageline($image, 0, $y, $width, $y, imagecolorallocate($image, (int) ($r1 + ($r2 - $r1) * $t), (int) ($g1 + ($g2 - $g1) * $t), (int) ($b1 + ($b2 - $b1) * $t)));
        }

        $sunX = 160 + ($seed * 97) % 480;
        imagefilledellipse($image, $sunX, 190, 150, 150, imagecolorallocate($image, ...$rgb($colors[2])));

        foreach ([[3, 330, 55], [4, 410, 40], [5, 490, 30]] as $layer => [$colorIndex, $base, $amplitude]) {
            $points = [0, $height];
            for ($x = 0; $x <= $width; $x += 20) {
                $points[] = $x;
                $points[] = (int) ($base + $amplitude * sin($x / (130 + $layer * 40) + $seed + $layer * 1.7));
            }
            $points[] = $width;
            $points[] = $height;
            imagefilledpolygon($image, $points, imagecolorallocate($image, ...$rgb($colors[$colorIndex])));
        }

        imagestring($image, 2, 24, $height - 30, 'Imagem ilustrativa - '.mb_strimwidth(Str::ascii($label), 0, 60, '...'), imagecolorallocatealpha($image, 255, 255, 255, 40));

        ob_start();
        imagejpeg($image, null, 85);
        Storage::disk('public')->put($path, (string) ob_get_clean());
        imagedestroy($image);

        return $path;
    }

    private function refreshPlaceholderImages(): void
    {
        ClassifiedImage::query()->where('path', 'like', '%/demo-%')->with('classified')->get()
            ->each(fn (ClassifiedImage $image) => $this->placeholderImage($image->path, $image->classified->title, $image->classified_id + $image->position));

        Event::query()->where('image_path', 'like', '%/demo.jpg')->get()
            ->each(fn (Event $event) => $this->placeholderImage($event->image_path, $event->title, $event->id + 2));

        Page::query()->where('cover_image_path', 'like', '%/demo.jpg')->get()
            ->each(fn (Page $page) => $this->placeholderImage($page->cover_image_path, $page->title, $page->id + 4));
    }

    private function reviewerId(): ?int
    {
        return User::query()->where('role', UserRole::SUPER_ADMIN)->value('id');
    }
}
