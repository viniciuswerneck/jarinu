<?php

namespace App\Console\Commands;

use App\Services\Overture\OverturePlaceImporter;
use Illuminate\Console\Command;

class ImportOvertureBusinessesCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'overture:import-businesses
        {--file= : Arquivo JSON exportado do Overture (padrão: database/data/overture/jarinu-places.json)}';

    /**
     * @var string
     */
    protected $description = 'Importa para o guia os comércios e serviços de Jarinu do Overture Maps';

    public function handle(OverturePlaceImporter $importer): int
    {
        $file = (string) ($this->option('file') ?: database_path('data/overture/jarinu-places.json'));

        if (! is_file($file)) {
            $this->error("Arquivo não encontrado: {$file}. Gere-o com database/data/overture/export-jarinu.sql.");

            return self::FAILURE;
        }

        $places = json_decode((string) file_get_contents($file), true);

        if (! is_array($places) || ! array_is_list($places)) {
            $this->error('Arquivo inválido: esperado um array JSON de lugares.');

            return self::FAILURE;
        }

        $result = $importer->import($places);

        $this->info(sprintf(
            'Importação Overture concluída: %d publicados, %d em rascunho (confiança baixa), %d já importados, %d já existiam no guia, %d fora do escopo, %d ignorados.',
            $result['imported'],
            $result['drafts'],
            $result['existing'],
            $result['duplicates'],
            $result['excluded'],
            $result['ignored'],
        ));

        return self::SUCCESS;
    }
}
