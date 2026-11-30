@if (! $business->is_claimed && ($business->source || $business->osm_id))
    @php
        [$sourceName, $sourceUrl] = match ($business->source) {
            \Database\Seeders\PrefeituraContentSeeder::SOURCE => ['Prefeitura de Jarinu (Turismo)', $business->source_url ?? 'https://www.jarinu.sp.gov.br/turismo'],
            \App\Services\Overture\OverturePlaceImporter::SOURCE => ['Overture Maps', 'https://overturemaps.org'],
            default => ['colaboradores do OpenStreetMap', 'https://www.openstreetmap.org/copyright'],
        };
    @endphp
    <div class="flex gap-3 rounded-2xl border border-sky-200 bg-sky-50 px-5 py-4 text-sm leading-6 text-sky-900">
        <svg viewBox="0 0 20 20" fill="currentColor" class="mt-0.5 h-5 w-5 shrink-0 text-sky-600" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd" /></svg>
        <p>
            <strong class="font-semibold">Perfil criado automaticamente a partir de dados públicos da internet</strong>
            (<a href="{{ $sourceUrl }}" target="_blank" rel="noopener noreferrer" class="underline hover:text-sky-700">{{ $sourceName }}</a>).
            Pode haver informações desatualizadas. Viu algo errado? <a href="#dados-corretos" class="font-semibold underline hover:text-sky-700">Avise a gente</a>.
        </p>
    </div>
@endif
