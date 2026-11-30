<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class TourismPagesSeeder extends Seeder
{
    public function run(): void
    {
        $sources = <<<'MD'


---

**Fontes consultadas:** [Secretaria de Turismo e Viagens de SP](https://plataforma.turismo.sp.gov.br/conheca-o-municipio-turistico-de-jarinu), [Viagem e Turismo](https://viagemeturismo.abril.com.br/brasil/o-que-fazer-em-jarinu-a-menos-de-uma-hora-de-sao-paulo/), [Prefeitura de Jarinu](https://www.jarinu.sp.gov.br/). Confirme horários, valores e funcionamento antes de visitar.
MD;

        $pages = [
            [
                'slug' => 'o-que-fazer-em-jarinu',
                'title' => 'O que fazer em Jarinu',
                'summary' => 'Um panorama rápido para quem quer passear pela cidade: campo, comida boa, natureza e eventos locais.',
                'position' => 1,
                'body' => <<<'MD'
Jarinu fica pertinho da capital paulista e combina clima de interior com opções variadas para um bate-volta ou fim de semana. A cidade faz parte do Circuito das Frutas e tem vocação para turismo rural, gastronômico e ao ar livre.

## Para começar

- **Passeios no campo:** propriedades rurais recebem visitantes com colheita, degustações e contato com a produção local.
- **Sabores da região:** morangos, cogumelos, queijos, vinhos, cachaças artesanais e cervejas fazem parte do roteiro.
- **Ar livre:** trilhas, cavalgadas e rotas de cicloturismo são opções para quem gosta de natureza.
- **Agenda local:** festas e eventos mudam ao longo do ano; vale conferir a [Agenda](/agenda) antes de sair de casa.

## Dica prática

Muitos atrativos funcionam por agendamento ou têm horário sazonal. Antes de pegar a estrada, confirme o funcionamento pelos canais oficiais do local.
MD,
            ],
            [
                'slug' => 'sabores-rurais-e-experiencias-no-campo',
                'title' => 'Sabores rurais e experiências no campo',
                'summary' => 'Colheita de morango, produtos artesanais e visitas a propriedades rurais da região.',
                'position' => 2,
                'body' => <<<'MD'
A zona rural de Jarinu é parte importante da experiência de quem visita a cidade. Em diferentes épocas do ano, é possível conhecer propriedades que produzem alimentos e recebem visitantes.

## Experiências comuns na região

- **Colheita de morango:** algumas propriedades trabalham com o formato “colha e pague” na safra.
- **Laticínios artesanais:** queijos, manteigas, iogurtes e doces de leite aparecem em roteiros rurais.
- **Cogumelos:** Jarinu é conhecida pela produção de cogumelos comestíveis; alguns produtores vendem diretamente.
- **Mel e agrofloresta:** iniciativas de meliponicultura apresentam abelhas nativas sem ferrão e práticas de educação ambiental.

## Antes de ir

- Verifique se é necessário agendar.
- Pergunte sobre forma de pagamento e acessibilidade.
- Em áreas rurais, prefira calçado confortável e leve água.
MD,
            ],
            [
                'slug' => 'adegas-vinicolas-e-artesanais',
                'title' => 'Adegas, vinícolas e artesanais',
                'summary' => 'Vinhos, cachaças, licores e cervejas artesanais produzidos em Jarinu e arredores.',
                'position' => 3,
                'body' => <<<'MD'
Jarinu também tem tradição em bebidas e produtos artesanais. O visitante encontra desde adegas familiares até pequenos produtores com degustações e venda direta.

## O que esperar

- **Vinícolas e adegas:** algumas abrem para visitação, degustação e refeições.
- **Cachaças e licores:** produtores artesanais costumam oferecer provas e produtos para levar.
- **Cerveja local:** há iniciativas que trabalham com ingredientes e processos autorais.

## Consumo responsável

Se for degustar bebidas alcoólicas, vá com motorista designado ou transporte por aplicativo. Respeite as regras de cada propriedade e os horários de visita.
MD,
            ],
            [
                'slug' => 'natureza-trilhas-e-cicloturismo',
                'title' => 'Natureza, trilhas e cicloturismo',
                'summary' => 'Opções ao ar livre para quem quer caminhar, pedalar ou simplesmente respirar ar do campo.',
                'position' => 4,
                'body' => <<<'MD'
Para quem prefere atividades ao ar livre, Jarinu oferece paisagem de serra, estradas rurais e rotas usadas por ciclistas e caminhantes.

## Atividades ao ar livre

- **Cicloturismo e MTB:** a região tem rotas conhecidas por ciclistas, incluindo percursos rurais e trajetos ligados ao Vale do Rio Jundiaí.
- **Caminhadas:** trilhas e áreas verdes pedem atenção ao clima, à sinalização e ao nível de dificuldade.
- **Passeios a cavalo:** algumas propriedades oferecem cavalgadas guiadas.

## Cuidados importantes

- Consulte a condição das trilhas antes de sair.
- Leve água, proteção solar e celular carregado.
- Respeite propriedades privadas e áreas de preservação.
- Em caso de emergência, acione os serviços oficiais.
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
                    'section' => Page::SECTION_TOURISM,
                    'title' => $page['title'],
                    'summary' => $page['summary'],
                    'body' => $page['body'].$sources,
                    'position' => $page['position'],
                    'is_published' => true,
                ],
            );
        }
    }

    private function editedByAdmin(string $slug): bool
    {
        return Page::query()
            ->where('slug', $slug)
            ->whereNotNull('updated_by')
            ->exists();
    }
}
