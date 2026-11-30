<?php

namespace App\Console\Commands;

use App\Services\Osm\OverpassBusinessImporter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Throwable;

class ImportOsmBusinessesCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'osm:import-businesses
        {--lat= : Latitude central da busca}
        {--lon= : Longitude central da busca}
        {--radius= : Raio da busca em metros}';

    /**
     * @var string
     */
    protected $description = 'Importa comércios e serviços do OpenStreetMap para o guia';

    public function handle(OverpassBusinessImporter $importer): int
    {
        $lat = (float) ($this->option('lat') ?? config('osm.default_lat'));
        $lon = (float) ($this->option('lon') ?? config('osm.default_lon'));
        $radius = (int) ($this->option('radius') ?? config('osm.default_radius'));
        $endpoint = (string) config('osm.endpoint');
        $timeout = (int) config('osm.timeout', 30);

        $query = $this->buildQuery($lat, $lon, $radius);

        try {
            $response = Http::timeout($timeout)
                ->asForm()
                ->acceptJson()
                ->post($endpoint, ['data' => $query]);
        } catch (Throwable $exception) {
            $this->error('Falha ao consultar Overpass API: '.$exception->getMessage());

            return self::FAILURE;
        }

        if ($response->failed()) {
            $this->error('Overpass API retornou erro HTTP '.$response->status().'.');

            return self::FAILURE;
        }

        $elements = $response->json('elements');
        if (! is_array($elements)) {
            $this->error('Resposta inválida da Overpass API: campo "elements" ausente.');

            return self::FAILURE;
        }

        $result = $importer->importElements($elements);

        $this->info(sprintf(
            'Importação OSM concluída: %d importados, %d atualizados, %d ignorados, %d preservados (reivindicados).',
            $result['imported'],
            $result['updated'],
            $result['ignored'],
            $result['skipped'],
        ));

        return self::SUCCESS;
    }

    private function buildQuery(float $lat, float $lon, int $radius): string
    {
        $filters = ['shop', 'amenity', 'tourism', 'office', 'craft', 'healthcare'];
        $parts = [];

        foreach ($filters as $filter) {
            foreach (['node', 'way', 'relation'] as $type) {
                $parts[] = sprintf('%s["name"]["%s"](around:%d,%s,%s);', $type, $filter, $radius, $lat, $lon);
            }
        }

        return sprintf(
            "[out:json][timeout:%d];\n(%s\n);\nout center;",
            (int) config('osm.timeout', 30),
            "\n  ".implode("\n  ", $parts),
        );
    }
}
