<?php

namespace App\Console\Commands;

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Services\Overture\OverturePlaceImporter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReclassifyOutrosCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'guide:reclassify-outros
        {--file= : Arquivo JSON exportado do Overture (padrão: database/data/overture/jarinu-places.json)}';

    /**
     * @var string
     */
    protected $description = 'Move para a categoria certa os comércios importados do Overture que ficaram em "Outros"';

    public function handle(OverturePlaceImporter $importer): int
    {
        $file = (string) ($this->option('file') ?: database_path('data/overture/jarinu-places.json'));
        $places = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;

        if (! is_array($places)) {
            $this->error("Arquivo do Overture não encontrado ou inválido: {$file}");

            return self::FAILURE;
        }

        $overtureCategories = collect($places)->pluck('category', 'id');
        $outrosId = $importer->categoryId('outros');
        $result = ['moved' => 0, 'unpublished' => 0, 'kept' => 0];

        // Só o que está em "Outros", veio do Overture e ninguém reivindicou:
        // o que o admin já recategorizou à mão fica como está.
        $businesses = Business::query()
            ->where('category_id', $outrosId)
            ->where('source', OverturePlaceImporter::SOURCE)
            ->where('is_claimed', false)
            ->get();

        DB::transaction(function () use ($businesses, $overtureCategories, $importer, $outrosId, &$result) {
            foreach ($businesses as $business) {
                $slug = OverturePlaceImporter::classify($business->name, $overtureCategories[$business->overture_id] ?? null);

                if ($slug === false) {
                    $business->update(['status' => BusinessStatus::DRAFT]);
                    $result['unpublished']++;

                    continue;
                }

                $categoryId = $importer->categoryId($slug);
                if ($categoryId === $outrosId) {
                    $result['kept']++;

                    continue;
                }

                $business->update(['category_id' => $categoryId]);
                $result['moved']++;
            }
        });

        $this->info(sprintf(
            'Reclassificação concluída: %d movidos, %d tirados do ar, %d continuam em Outros.',
            $result['moved'],
            $result['unpublished'],
            $result['kept'],
        ));

        return self::SUCCESS;
    }
}
