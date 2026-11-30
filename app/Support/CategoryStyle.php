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
     * @var array<string, array{0: string, 1: string}>
     */
    private const SLUGS = [
        'alimentacao' => ['clay', 'food'],
        'restaurantes' => ['clay', 'food'],
        'padarias' => ['sun', 'cake'],
        'mercados' => ['green', 'cart'],
        'farmacias' => ['rose', 'pill'],
        'saude' => ['rose', 'heart'],
        'servicos' => ['sky', 'briefcase'],
        'construcao-e-reforma' => ['sun', 'wrench'],
        'automotivo' => ['stone', 'car'],
        'educacao' => ['violet', 'school'],
        'beleza-e-estetica' => ['rose', 'sparkles'],
        'moda-e-acessorios' => ['violet', 'bag'],
        'pet-shop' => ['teal', 'heart'],
        'imobiliarias' => ['green', 'home'],
        'profissionais' => ['sky', 'briefcase'],
        'lazer' => ['teal', 'sun'],
        'hospedagem' => ['violet', 'home'],
        'industria' => ['stone', 'wrench'],
        'lojas-e-presentes' => ['clay', 'store'],
        'sitios-e-chacaras' => ['green', 'leaf'],
        'associacoes-e-entidades' => ['sky', 'users'],
        'eletronicos' => ['sky', 'computer'],
        'celulares' => ['sky', 'phone'],
        'moveis' => ['clay', 'home'],
        'eletrodomesticos' => ['stone', 'home'],
        'veiculos' => ['stone', 'car'],
        'roupas-e-calcados' => ['violet', 'bag'],
        'infantil' => ['sun', 'sparkles'],
        'esporte-e-lazer' => ['teal', 'trophy'],
        'ferramentas' => ['sun', 'wrench'],
        'animais-e-acessorios' => ['teal', 'heart'],
        'casa-e-jardim' => ['green', 'leaf'],
        'festas' => ['clay', 'sparkles'],
        'cultura' => ['violet', 'music'],
        'esportes' => ['teal', 'trophy'],
        'comunidade' => ['green', 'users'],
        'religioso' => ['sky', 'church'],
        'feiras' => ['sun', 'cart'],
    ];

    private const FALLBACK_TONES = ['green', 'sun', 'clay', 'sky', 'violet', 'teal', 'rose'];

    /**
     * @return array{bg: string, soft: string, text: string, ring: string, bar: string, icon: string}
     */
    public static function for(?Category $category): array
    {
        if ($category === null) {
            return [...self::TONES['stone'], 'icon' => 'tag'];
        }

        [$tone, $icon] = self::SLUGS[$category->slug]
            ?? [self::FALLBACK_TONES[crc32($category->slug) % count(self::FALLBACK_TONES)], 'tag'];

        return [...self::TONES[$tone], 'icon' => $icon];
    }
}
