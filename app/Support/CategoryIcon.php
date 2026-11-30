<?php

namespace App\Support;

use App\Models\Category;

/**
 * Ícones Font Awesome Free (solid, CC BY 4.0) das categorias. Os SVGs ficam em resources/svg/fa.
 * Para acrescentar um ícone: copie o SVG de @fortawesome/fontawesome-free/svgs/solid e inclua em OPTIONS.
 */
class CategoryIcon
{
    public const FALLBACK = 'tag';

    /**
     * Ícones que o admin pode escolher: nome => palavras para a busca do seletor.
     *
     * @var array<string, string>
     */
    public const OPTIONS = [
        'utensils' => 'Talheres, restaurante, comida',
        'burger' => 'Hambúrguer, lanche, alimentação',
        'pizza-slice' => 'Pizza, pizzaria',
        'mug-hot' => 'Café, xícara, cafeteria',
        'mug-saucer' => 'Café, chá, xícara',
        'bread-slice' => 'Pão, padaria',
        'cake-candles' => 'Bolo, doceria, confeitaria, aniversário',
        'ice-cream' => 'Sorvete, sorveteria',
        'wine-glass' => 'Vinho, bar, bebidas, adega',
        'cart-shopping' => 'Carrinho, mercado, supermercado',
        'basket-shopping' => 'Cesta, feira, hortifrúti',
        'store' => 'Loja, comércio',
        'gift' => 'Presente, presentes',
        'tag' => 'Etiqueta, outros, geral',
        'pills' => 'Remédio, farmácia',
        'prescription-bottle-medical' => 'Remédio, farmácia, manipulação',
        'stethoscope' => 'Médico, saúde, clínica',
        'heart-pulse' => 'Saúde, coração, cardiologia',
        'tooth' => 'Dentista, odontologia',
        'briefcase' => 'Maleta, serviços, escritório',
        'user-tie' => 'Profissional, consultoria',
        'scale-balanced' => 'Advogado, justiça, direito',
        'calculator' => 'Contador, contabilidade',
        'screwdriver-wrench' => 'Ferramentas, manutenção, conserto',
        'wrench' => 'Chave, mecânica, reparo',
        'hammer' => 'Martelo, construção, marcenaria',
        'toolbox' => 'Caixa de ferramentas, ferragens',
        'paint-roller' => 'Pintura, pintor, reforma',
        'trowel-bricks' => 'Construção, pedreiro, reforma, material',
        'car' => 'Carro, automotivo, oficina',
        'car-side' => 'Carro, veículos',
        'motorcycle' => 'Moto, motocicleta',
        'truck' => 'Caminhão, frete, mudança, transporte',
        'bus' => 'Ônibus, transporte',
        'gas-pump' => 'Posto, combustível',
        'graduation-cap' => 'Formatura, educação, faculdade',
        'school' => 'Escola, educação',
        'book' => 'Livro, livraria, curso',
        'scissors' => 'Tesoura, cabeleireiro, salão, beleza',
        'spa' => 'Spa, estética, massagem, bem-estar',
        'wand-magic-sparkles' => 'Maquiagem, beleza, estética',
        'shirt' => 'Camiseta, roupa, moda',
        'bag-shopping' => 'Sacola, compras, moda, calçados',
        'gem' => 'Joia, joalheria, acessórios',
        'paw' => 'Pata, pet, animais, veterinário',
        'dog' => 'Cachorro, pet, animais',
        'fish' => 'Peixe, pesca, peixaria',
        'house' => 'Casa, lar',
        'building' => 'Prédio, empresa, condomínio',
        'key' => 'Chave, imobiliária, aluguel, chaveiro',
        'umbrella-beach' => 'Guarda-sol, lazer, férias, turismo',
        'tree' => 'Árvore, natureza, parque',
        'person-swimming' => 'Natação, piscina',
        'bed' => 'Cama, hospedagem, pousada',
        'hotel' => 'Hotel, hospedagem',
        'industry' => 'Indústria, fábrica',
        'tractor' => 'Trator, sítio, chácara, rural',
        'wheat-awn' => 'Trigo, agricultura, rural',
        'leaf' => 'Folha, natureza, jardim',
        'seedling' => 'Muda, jardim, plantas, paisagismo',
        'people-group' => 'Pessoas, grupo, associação, comunidade',
        'hand-holding-heart' => 'Doação, solidariedade, ONG, comunidade',
        'laptop' => 'Notebook, informática, eletrônicos',
        'mobile-screen' => 'Celular, telefone',
        'couch' => 'Sofá, móveis, decoração',
        'blender' => 'Liquidificador, eletrodomésticos',
        'futbol' => 'Futebol, bola, esporte',
        'volleyball' => 'Vôlei, esporte',
        'trophy' => 'Troféu, esportes, campeonato',
        'bicycle' => 'Bicicleta, ciclismo',
        'dumbbell' => 'Academia, musculação, fitness',
        'baby' => 'Bebê, infantil, criança',
        'champagne-glasses' => 'Brinde, festa, eventos',
        'masks-theater' => 'Teatro, cultura, arte',
        'music' => 'Música, show',
        'guitar' => 'Violão, música, show',
        'palette' => 'Paleta, arte, artesanato',
        'camera' => 'Câmera, fotografia',
        'church' => 'Igreja, religioso',
        'calendar-days' => 'Calendário, agenda, evento',
    ];

    /**
     * Ícone padrão de cada categoria conhecida (por slug), quando o admin não escolheu um.
     *
     * @var array<string, string>
     */
    public const DEFAULTS = [
        // Guia
        'alimentacao' => 'burger',
        'restaurantes' => 'utensils',
        'padarias' => 'bread-slice',
        'mercados' => 'cart-shopping',
        'farmacias' => 'pills',
        'saude' => 'stethoscope',
        'servicos' => 'briefcase',
        'construcao-e-reforma' => 'trowel-bricks',
        'automotivo' => 'car',
        'educacao' => 'graduation-cap',
        'beleza-e-estetica' => 'scissors',
        'moda-e-acessorios' => 'shirt',
        'pet-shop' => 'paw',
        'imobiliarias' => 'key',
        'profissionais' => 'user-tie',
        'lazer' => 'umbrella-beach',
        'hospedagem' => 'bed',
        'industria' => 'industry',
        'lojas-e-presentes' => 'gift',
        'sitios-e-chacaras' => 'tractor',
        'associacoes-e-entidades' => 'people-group',
        'outros' => 'tag',
        // Classificados
        'eletronicos' => 'laptop',
        'celulares' => 'mobile-screen',
        'moveis' => 'couch',
        'eletrodomesticos' => 'blender',
        'veiculos' => 'car-side',
        'roupas-e-calcados' => 'bag-shopping',
        'infantil' => 'baby',
        'esporte-e-lazer' => 'futbol',
        'ferramentas' => 'toolbox',
        'animais-e-acessorios' => 'dog',
        'casa-e-jardim' => 'seedling',
        // Agenda
        'festas' => 'champagne-glasses',
        'cultura' => 'masks-theater',
        'esportes' => 'trophy',
        'comunidade' => 'hand-holding-heart',
        'religioso' => 'church',
        'feiras' => 'basket-shopping',
    ];

    /** @var array<string, array{viewBox: string, body: string}> */
    private static array $cache = [];

    public static function for(?Category $category): string
    {
        if ($category === null) {
            return self::FALLBACK;
        }

        if ($category->icon && isset(self::OPTIONS[$category->icon])) {
            return $category->icon;
        }

        return self::DEFAULTS[$category->slug] ?? self::FALLBACK;
    }

    /**
     * Partes do SVG do ícone (viewBox e conteúdo interno), lidas uma vez por processo.
     *
     * @return array{viewBox: string, body: string}
     */
    public static function svg(string $name): array
    {
        if (! preg_match('/^[a-z0-9-]+$/', $name) || ! is_file(resource_path("svg/fa/{$name}.svg"))) {
            $name = self::FALLBACK;
        }

        return self::$cache[$name] ??= self::parse((string) file_get_contents(resource_path("svg/fa/{$name}.svg")));
    }

    /**
     * @return array{viewBox: string, body: string}
     */
    private static function parse(string $svg): array
    {
        preg_match('/viewBox="([^"]+)"/', $svg, $viewBox);
        preg_match('/<svg[^>]*>(.*)<\/svg>/s', $svg, $body);

        return ['viewBox' => $viewBox[1] ?? '0 0 512 512', 'body' => $body[1] ?? ''];
    }
}
