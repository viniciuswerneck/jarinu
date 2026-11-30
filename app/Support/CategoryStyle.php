<?php

namespace App\Support;

use App\Models\Category;

class CategoryStyle
{
    /**
     * @var array<string, array{bg: string, soft: string, text: string, ring: string, bar: string}>
     */
    private const TONES = [
        'green' => ['bg' => 'bg-brand-600', 'soft' => 'bg-brand-50', 'text' => 'text-brand-700', 'ring' => 'ring-brand-200', 'bar' => 'from-brand-500 to-brand-700'],
        'sun' => ['bg' => 'bg-sun-500', 'soft' => 'bg-sun-50', 'text' => 'text-sun-700', 'ring' => 'ring-sun-200', 'bar' => 'from-sun-300 to-sun-500'],
        'clay' => ['bg' => 'bg-clay-500', 'soft' => 'bg-clay-50', 'text' => 'text-clay-600', 'ring' => 'ring-clay-200', 'bar' => 'from-clay-400 to-clay-600'],
        'sky' => ['bg' => 'bg-sky-600', 'soft' => 'bg-sky-50', 'text' => 'text-sky-700', 'ring' => 'ring-sky-200', 'bar' => 'from-sky-400 to-sky-600'],
        'rose' => ['bg' => 'bg-rose-500', 'soft' => 'bg-rose-50', 'text' => 'text-rose-600', 'ring' => 'ring-rose-200', 'bar' => 'from-rose-400 to-rose-600'],
        'violet' => ['bg' => 'bg-violet-600', 'soft' => 'bg-violet-50', 'text' => 'text-violet-700', 'ring' => 'ring-violet-200', 'bar' => 'from-violet-400 to-violet-600'],
        'teal' => ['bg' => 'bg-teal-600', 'soft' => 'bg-teal-50', 'text' => 'text-teal-700', 'ring' => 'ring-teal-200', 'bar' => 'from-teal-400 to-teal-600'],
        'stone' => ['bg' => 'bg-stone-500', 'soft' => 'bg-stone-100', 'text' => 'text-stone-700', 'ring' => 'ring-stone-200', 'bar' => 'from-stone-400 to-stone-600'],
    ];

    /**
     * @var array<string, string> slug => tom de cor (o ícone vem de CategoryIcon)
     */
    private const SLUGS = [
        'alimentacao' => 'clay',
        'restaurantes' => 'clay',
        'padarias' => 'sun',
        'mercados' => 'green',
        'farmacias' => 'rose',
        'saude' => 'rose',
        'servicos' => 'sky',
        'construcao-e-reforma' => 'sun',
        'automotivo' => 'stone',
        'educacao' => 'violet',
        'beleza-e-estetica' => 'rose',
        'moda-e-acessorios' => 'violet',
        'pet-shop' => 'teal',
        'imobiliarias' => 'green',
        'profissionais' => 'sky',
        'lazer' => 'teal',
        'hospedagem' => 'violet',
        'industria' => 'stone',
        'lojas-e-presentes' => 'clay',
        'sitios-e-chacaras' => 'green',
        'associacoes-e-entidades' => 'sky',
        'eletronicos' => 'sky',
        'celulares' => 'sky',
        'moveis' => 'clay',
        'eletrodomesticos' => 'stone',
        'veiculos' => 'stone',
        'roupas-e-calcados' => 'violet',
        'infantil' => 'sun',
        'esporte-e-lazer' => 'teal',
        'ferramentas' => 'sun',
        'animais-e-acessorios' => 'teal',
        'casa-e-jardim' => 'green',
        'festas' => 'clay',
        'cultura' => 'violet',
        'esportes' => 'teal',
        'comunidade' => 'green',
        'religioso' => 'sky',
        'feiras' => 'sun',
    ];

    private const FALLBACK_TONES = ['green', 'sun', 'clay', 'sky', 'violet', 'teal', 'rose'];

    /**
     * @return array{bg: string, soft: string, text: string, ring: string, bar: string, icon: string}
     */
    public static function for(?Category $category): array
    {
        if ($category === null) {
            return [...self::TONES['stone'], 'icon' => CategoryIcon::FALLBACK];
        }

        $tone = self::SLUGS[$category->slug]
            ?? self::FALLBACK_TONES[crc32($category->slug) % count(self::FALLBACK_TONES)];

        return [...self::TONES[$tone], 'icon' => CategoryIcon::for($category)];
    }
}
