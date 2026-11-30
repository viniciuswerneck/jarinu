<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tira dos textos já publicados as menções a Overture Maps, Prefeitura e
     * demais fontes, para o site não parecer ligado a elas. Só troca os
     * trechos exatos que os seeders gravaram; o resto do texto (inclusive
     * edições feitas pelo admin) fica como está.
     *
     * @var array<string, string>
     */
    private const REPLACEMENTS = [
        // Sobre, Termos e Privacidade
        'os perfis iniciais vêm de dados públicos da Prefeitura de Jarinu e do OpenStreetMap.' => 'os perfis iniciais vêm de dados públicos encontrados na internet.',
        '- **História:** textos sobre a cidade, com as fontes indicadas.' => '- **História:** textos sobre a cidade.',
        'a partir de **dados públicos** (Prefeitura de Jarinu e OpenStreetMap) e aparecem' => 'a partir de **dados públicos encontrados na internet** e aparecem',
        'a partir de **dados públicos**: a base aberta do **Overture Maps** (que reúne informações públicas de estabelecimentos) e a página de Turismo da Prefeitura de Jarinu. São dados' => 'a partir de **dados públicos encontrados na internet**, como bases abertas de estabelecimentos e sites públicos. São dados',
        'de oferecer um guia útil da cidade, sempre indicando a fonte no perfil.' => 'de oferecer um guia útil da cidade, sempre avisando no perfil que os dados vieram de fontes públicas.',

        // História
        "\n\n---\n\n*Fontes: [Prefeitura de Jarinu – Sobre a Cidade](https://www.jarinu.sp.gov.br/cidade/sobre-a-cidade) e IBGE (História resumida, Área territorial 2022 e Censo 2022).*" => '',
        'é lembrado pela Prefeitura como uma das personalidades da cidade.' => 'é lembrado como uma das personalidades da cidade.',
        'listado pela Prefeitura entre os atrativos históricos do município.' => 'um dos atrativos históricos do município.',
        'Segundo a Prefeitura, está **fechado para um projeto de restauro**.' => 'Está **fechado para um projeto de restauro**.',
        'Dois dos destaques do turismo local apontados pela Prefeitura.' => 'Dois dos destaques do turismo local.',
        'divulgada pela Prefeitura entre os destaques do turismo de Jarinu.' => 'e um dos destaques do turismo de Jarinu.',

        // Turismo
        '**Fontes consultadas:** [Secretaria de Turismo e Viagens de SP](https://plataforma.turismo.sp.gov.br/conheca-o-municipio-turistico-de-jarinu), [Viagem e Turismo](https://viagemeturismo.abril.com.br/brasil/o-que-fazer-em-jarinu-a-menos-de-uma-hora-de-sao-paulo/), [Prefeitura de Jarinu](https://www.jarinu.sp.gov.br/). ' => '',

        // Serviços
        '> O Tem em Jarinu é uma iniciativa independente e **não é o site oficial da Prefeitura**. Os links abaixo' => '> Os links abaixo',
        '*Informações reunidas a partir do [site oficial da Prefeitura de Jarinu](https://www.jarinu.sp.gov.br). Os números de emergência são nacionais.*' => '*Os números de emergência são nacionais.*',
    ];

    public function up(): void
    {
        DB::table('pages')->select(['id', 'body'])->orderBy('id')->each(function (object $page): void {
            $body = strtr((string) $page->body, self::REPLACEMENTS);

            // "Uma das festas..., divulgada pela" vira ", e um dos" sem a vírgula.
            $body = str_replace('tradicionais da cidade, e um dos destaques', 'tradicionais da cidade e um dos destaques', $body);

            if ($body !== $page->body) {
                DB::table('pages')->where('id', $page->id)->update(['body' => $body]);
            }
        });
    }

    public function down(): void
    {
        // Sem volta: os créditos foram removidos de propósito.
    }
};
