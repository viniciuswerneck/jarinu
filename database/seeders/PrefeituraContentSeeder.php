<?php

namespace Database\Seeders;

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\Category;
use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Conteúdo real baseado em dados públicos da Prefeitura de Jarinu e do IBGE.
 * Idempotente: pode rodar novamente para atualizar sem duplicar nem sobrescrever perfis reivindicados.
 */
class PrefeituraContentSeeder extends Seeder
{
    public const SOURCE = 'prefeitura';

    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $this->seedHistoryPages();
        $this->seedServicesPage();
        $this->seedBusinesses();
    }

    private function seedHistoryPages(): void
    {
        $sources = "\n\n---\n\n*Fontes: [Prefeitura de Jarinu – Sobre a Cidade](https://www.jarinu.sp.gov.br/cidade/sobre-a-cidade) e IBGE (História resumida, Área territorial 2022 e Censo 2022).*";

        $pages = [
            [
                'slug' => 'origem-de-jarinu',
                'title' => 'A origem de Jarinu',
                'summary' => 'Das fazendas da região de Caioçara à freguesia de Campo Largo do Atibaia.',
                'position' => 1,
                'body' => <<<'MD'
## Antes da cidade

Em meados do século XVII, por volta de 1650, a região onde hoje está Jarinu já era ocupada por fazendas e conhecida como **Caioçara**.

## Quem fundou?

Há duas versões para a fundação do povoado. A tradição popular atribui a origem a **José Inácio da Silveira** (ou da Silva) e a outros moradores. Outra versão credita a fundação ao **capitão Lourenço Franco da Rocha** e à sua esposa, **Rita de Cássia Moraes**.

## A capela de Nossa Senhora do Carmo

Em **1807**, foi constituído um patrimônio de terras em nome de **Nossa Senhora do Carmo** — a origem da igreja Matriz e da devoção que até hoje é a padroeira da cidade, celebrada em **16 de julho**.

## Curato, freguesia e o nome

- **12 de outubro de 1830** — a capela é elevada a curato.
- **5 de fevereiro de 1842** — o povoado se torna freguesia, instalada no ano seguinte.
- Durante esse período, Jarinu pertenceu a Atibaia, com uma breve passagem pelo município de Jundiaí entre **1844 e 1846**.

O lugar era chamado de **Campo Largo do Atibaia**, ou simplesmente Campo Largo. O nome **Jarinu** foi adotado depois e seria a forma em tupi de "campo largo" — uma tradução que, segundo a própria Prefeitura, hoje é questionada.

## A primeira tentativa de autonomia

Em **1895** houve uma tentativa de emancipação, que não se concretizou. A autonomia só viria mais de cinquenta anos depois.
MD,
            ],
            [
                'slug' => 'jarinu-hoje',
                'title' => 'Emancipação e a Jarinu de hoje',
                'summary' => 'O município nasceu em 17 de abril de 1949. Conheça os números e as datas da cidade.',
                'position' => 2,
                'body' => <<<'MD'
## 17 de abril de 1949

Jarinu conquistou sua emancipação político-administrativa em **17 de abril de 1949**, deixando de ser distrito de Atibaia. A data é feriado municipal e marca o aniversário da cidade.

## Jarinu em números

| | |
| --- | --- |
| **Gentílico** | jarinuense |
| **População** | 37.535 habitantes (Censo 2022) |
| **Área** | 207,549 km² (IBGE, 2022) |
| **Região** | Região Metropolitana de Jundiaí, criada pela Lei Complementar nº 1.362, de 30 de novembro de 2021 |
| **Distâncias** | 51 km da capital paulista e 40 km de Campinas, em linha reta |
| **Limites** | Itatiba e Bragança Paulista (norte), Campo Limpo Paulista (sul), Atibaia (leste) e Jundiaí (oeste) |

## Datas da cidade

- **17 de abril** — aniversário de emancipação.
- **16 de julho** — dia de Nossa Senhora do Carmo, padroeira de Jarinu.

## Um jarinuense ilustre

O professor **Francisco da Silveira Bueno**, nascido em **20 de agosto de 1898**, é lembrado pela Prefeitura como uma das personalidades da cidade. Poeta, gramático e lexicógrafo, tornou-se conhecido em todo o país pelos seus dicionários da língua portuguesa.
MD,
            ],
            [
                'slug' => 'lugares-para-conhecer',
                'title' => 'Lugares para conhecer',
                'summary' => 'Igreja Matriz, Centro Histórico Cultural, Praça do Cristo e outros pontos da cidade.',
                'position' => 3,
                'body' => <<<'MD'
## Igreja Matriz de Nossa Senhora do Carmo

A igreja da padroeira da cidade tem origem no patrimônio de terras doado a Nossa Senhora do Carmo em 1807. Fica na Praça da Matriz, no Centro.

## Centro Histórico Cultural Divanir Vitório Contesini

Espaço dedicado à memória e à cultura de Jarinu, listado pela Prefeitura entre os atrativos históricos do município.

## Casarão de José Ignácio

Um dos casarões históricos da cidade. Segundo a Prefeitura, está **fechado para um projeto de restauro**.

## Praça do Cristo e Parque Orestes Lorencini

Dois dos destaques do turismo local apontados pela Prefeitura.

## Festa do Morango

Uma das festas mais tradicionais da cidade, divulgada pela Prefeitura entre os destaques do turismo de Jarinu. Acompanhe as datas na [Agenda](/agenda).

> Conhece a história de algum desses lugares ou tem fotos antigas de Jarinu? Ajude a contar essa história — [fale com a equipe do Tem em Jarinu](/contato).
MD,
            ],
        ];

        foreach ($pages as $page) {
            if ($this->editedByAdmin($page['slug'])) {
                continue;
            }

            Page::query()->updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'section' => Page::SECTION_HISTORY,
                    'title' => $page['title'],
                    'summary' => $page['summary'],
                    'body' => $page['body'].$sources,
                    'position' => $page['position'],
                    'is_published' => true,
                ],
            );
        }
    }

    private function seedServicesPage(): void
    {
        $gov = 'https://www.jarinu.sp.gov.br';

        $body = <<<MD
> O Tem em Jarinu é uma iniciativa independente e **não é o site oficial da Prefeitura**. Os links abaixo levam aos canais oficiais. Confirme horários e telefones antes de se deslocar.

## Emergências

| Serviço | Telefone |
| --- | --- |
| Polícia Militar | **190** |
| SAMU | **192** |
| Corpo de Bombeiros | **193** |
| Defesa Civil | **199** |

## Atendimento da Prefeitura

- **Endereço:** Praça Francisco Alves de Siqueira Jr, nº 111 – Jardim da Saúde – CEP 13240-187
- **Telefone:** (11) 4016-8200
- **Funcionamento:** segunda a sexta, das 8h às 17h
- **Atendimento presencial:** segunda a sexta, das 8h30 às 16h

## Serviços on-line

- [IPTU, Alvará e ISS on-line]({$gov}/servicos/iptu-alvara-e-iss-online)
- [Emissão de certidões]({$gov}/servicos/impressao-de-certidoes)
- [Nota Fiscal de Serviços Eletrônica]({$gov}/servicos/nota-fiscal-de-servicos-eletronica)
- [ISS Digital]({$gov}/servicos/iss-digital)
- [Empresa Digital]({$gov}/servicos/empresa-digital)
- [Jarinu Sem Papel (protocolos pelo 1Doc)](https://jarinu.1doc.com.br/atendimento)
- [Consulta de multas de trânsito](https://jarinu.consultacidadao.com.br/)
- [Ouvidoria e SIC – acesso à informação]({$gov}/ouvidoria)

## Emprego e cursos

- [Jarinu Emprega Mais – vagas]({$gov}/empregamais)
- [Cursos gratuitos]({$gov}/empregamais/cursos)
- [Concursos e processos seletivos]({$gov}/prefeitura/concursos-e-processos-seletivos)
- [Aulas esportivas e culturais]({$gov}/aulas-esportivas-e-culturais)

## Centro de Soluções

O [Centro de Soluções]({$gov}/centro-de-solucoes) reúne **Poupatempo**, **Procon**, **Sebrae Aqui**, **Banco do Povo** e cursos profissionalizantes em um só lugar.

## Saúde e assistência

- [UBS 12 horas]({$gov}/ubs12h)
- [Casa da Mulher]({$gov}/casadamulher)
- [Viva Mais Saudável]({$gov}/vivamaissaudavel)
- [Secretaria de Saúde]({$gov}/secretarias/saude)

## Transparência e publicações oficiais

- [Diário Oficial Eletrônico]({$gov}/diariooficial)
- [Portal da Transparência](https://webapp1-jarinu.cidade360.cloud/pronimtb/)
- [Licitações]({$gov}/licitacoes)
- [Leis e decretos]({$gov}/leis)

## Canais oficiais da Prefeitura

- [Site oficial]({$gov})
- [Instagram @prefeituradejarinu](https://instagram.com/prefeituradejarinu)
- [Facebook](https://www.facebook.com/prefeituradejarinu)

---

*Informações reunidas a partir do [site oficial da Prefeitura de Jarinu]({$gov}). Os números de emergência são nacionais.*
MD;

        if ($this->editedByAdmin('servicos')) {
            return;
        }

        Page::query()->updateOrCreate(
            ['slug' => 'servicos'],
            [
                'section' => Page::SECTION_INSTITUTIONAL,
                'title' => 'Serviços da Prefeitura',
                'summary' => 'Telefones de emergência, atendimento da Prefeitura e atalhos para os serviços on-line oficiais.',
                'body' => $body,
                'position' => 0,
                'is_published' => true,
            ],
        );
    }

    private function editedByAdmin(string $slug): bool
    {
        return Page::query()->where('slug', $slug)->whereNotNull('updated_by')->exists();
    }

    private function seedBusinesses(): void
    {
        $categories = Category::query()->where('type', 'guide')->pluck('id', 'slug');

        foreach (require database_path('data/prefeitura-turismo.php') as $row) {
            [$name, $categorySlug, $address, $neighborhood, $phone, $sourceUrl] = $row;
            $website = $row[6] ?? null;

            $existing = Business::query()->where('source', self::SOURCE)->where('name', $name)->first();

            if ($existing?->is_claimed) {
                continue;
            }

            $attributes = [
                'category_id' => $categories[$categorySlug] ?? null,
                'name' => $name,
                'address' => $address,
                'neighborhood' => $neighborhood,
                'city' => 'Jarinu',
                'state' => 'SP',
                'phone' => $phone,
                'website' => $website,
                'source' => self::SOURCE,
                'source_url' => $sourceUrl,
            ];

            if ($existing) {
                $existing->update($attributes);

                continue;
            }

            Business::query()->create([
                ...$attributes,
                'slug' => Business::uniqueSlug($name),
                'status' => BusinessStatus::PUBLISHED,
                'is_claimed' => false,
            ]);
        }
    }
}
