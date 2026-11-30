<?php

namespace App\Services\Overture;

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Importa lugares do Overture Maps (tema "places") para o guia.
 *
 * Lugares que não são comércio ou serviço (igrejas, órgãos públicos, praças...)
 * ficam de fora, assim como os que já existem no guia com o mesmo nome. Os de
 * confiança baixa entram como rascunho para o admin revisar antes de publicar.
 */
class OverturePlaceImporter
{
    public const SOURCE = 'overture';

    public const MIN_CONFIDENCE_TO_PUBLISH = 0.5;

    /**
     * Categorias do Overture que não são comércio nem serviço.
     *
     * @var list<string>
     */
    private const EXCLUDED_CATEGORIES = [
        'christian_place_of_worship', 'religious_organization', 'government_office',
        'community_and_government', 'police_station', 'courthouse', 'public_utility',
        'public_transit_facility_or_service', 'historic_site', 'park', 'river',
        'public_plaza', 'library', 'museum', 'cultural_center', 'community_center',
        'civic_organization', 'sport_field', 'sport_team', 'sport_league',
        'swimming_pool', 'elementary_school', 'research_institute',
    ];

    /**
     * @var array<string, list<string>>
     */
    private const CATEGORY_MAP = [
        'restaurantes' => ['restaurant', 'fast_food_restaurant'],
        'alimentacao' => ['casual_eatery', 'bar', 'cafe', 'brewery', 'distillery', 'smoothie_juice_bar', 'food_and_drink', 'food_service'],
        'mercados' => ['food_and_beverage_store', 'convenience_store', 'farmers_market', 'wholesaler'],
        'farmacias' => ['pharmacy_and_drug_store'],
        'beleza-e-estetica' => ['personal_or_beauty_service', 'personal_care_and_beauty_store', 'wellness_service'],
        'moda-e-acessorios' => ['fashion_and_apparel_store', 'second_hand_store'],
        'construcao-e-reforma' => ['hardware_home_and_garden_store', 'building_or_construction_service', 'home_service'],
        'imobiliarias' => ['real_estate_service'],
        'automotivo' => ['automotive_service', 'gas_station', 'fueling_station', 'vehicle_parts_store', 'auto_dealer', 'vehicle_dealer', 'vehicle_service'],
        'saude' => [
            'dental_clinic', 'behavioral_or_mental_health_clinic', 'diagnostics_imaging_or_lab_service',
            'physical_medicine_and_rehabilitation', 'complementary_and_alternative_medicine', 'hospital',
            'outpatient_care_facility', 'health_care', 'surgery', 'primary_care_or_general_clinic',
            'specialized_health_care', 'vision_or_eye_care_clinic', 'senior_living_facility',
        ],
        'pet-shop' => ['animal_or_pet_service', 'animal_and_pet_store'],
        'hospedagem' => ['hotel', 'lodging', 'private_lodging', 'inn', 'bed_and_breakfast'],
        'educacao' => ['specialty_school', 'education', 'college_university', 'tutoring_service', 'place_of_learning'],
        'lazer' => [
            'sport_or_fitness_facility', 'gym', 'fitness_studio', 'music_venue', 'arts_and_entertainment',
            'gaming_venue', 'sports_and_recreation', 'sport_or_recreation_club',
        ],
        'profissionais' => ['professional_service', 'attorney_or_law_firm', 'design_service', 'media_service'],
        'servicos' => [
            'technical_service', 'b2b_service', 'financial_service', 'bank_or_credit_union', 'printing_service',
            'laundry_service', 'rental_service', 'shipping_or_delivery_service', 'storage_facility',
            'event_or_party_service', 'travel_service', 'travel_and_transportation', 'family_service',
            'b2b_industrial_and_machine_service', 'b2b_energy_and_utility_service', 'b2b_transportation_and_storage_service',
        ],
    ];

    /**
     * O nome diz mais que a categoria do Overture nestes casos (ex.: padarias
     * aparecem como "food_and_beverage_store").
     *
     * @var array<string, string>
     */
    private const NAME_CATEGORY_PATTERNS = [
        '/\b(padaria|panificadora|confeitaria)\b/u' => 'padarias',
        '/\b(farmacia|drogaria)\b/u' => 'farmacias',
        '/\b(supermercado|mercado|mercearia|hortifruti|acougue|emporio)\b/u' => 'mercados',
        '/\b(pet ?shop|veterinari[ao])\b/u' => 'pet-shop',
        '/\b(imobiliaria|imoveis)\b/u' => 'imobiliarias',
        '/\b(pousada|hotel|chale|chales)\b/u' => 'hospedagem',
    ];

    /**
     * @var array<string, int>|null
     */
    private ?array $categoryIds = null;

    /**
     * @param  iterable<array<string, mixed>>  $places
     * @return array{imported: int, drafts: int, existing: int, duplicates: int, excluded: int, ignored: int}
     */
    public function import(iterable $places): array
    {
        return DB::transaction(fn () => $this->importPlaces($places));
    }

    /**
     * @param  iterable<array<string, mixed>>  $places
     * @return array{imported: int, drafts: int, existing: int, duplicates: int, excluded: int, ignored: int}
     */
    private function importPlaces(iterable $places): array
    {
        $result = ['imported' => 0, 'drafts' => 0, 'existing' => 0, 'duplicates' => 0, 'excluded' => 0, 'ignored' => 0];

        $knownNames = Business::query()->pluck('name')
            ->mapWithKeys(fn (string $name) => [self::normalizeName($name) => true])
            ->all();
        $knownIds = Business::query()->whereNotNull('overture_id')->pluck('overture_id')->flip()->all();

        foreach ($places as $place) {
            $id = trim((string) ($place['id'] ?? ''));
            $name = self::cleanName((string) ($place['name'] ?? ''));

            if ($id === '' || $name === '') {
                $result['ignored']++;

                continue;
            }

            if (isset($knownIds[$id])) {
                $result['existing']++;

                continue;
            }

            if (in_array($place['category'] ?? null, self::EXCLUDED_CATEGORIES, true)) {
                $result['excluded']++;

                continue;
            }

            $normalized = self::normalizeName($name);
            if ($normalized === '' || isset($knownNames[$normalized])) {
                $result['duplicates']++;

                continue;
            }

            $confidence = (float) ($place['confidence'] ?? 0);
            $published = $confidence >= self::MIN_CONFIDENCE_TO_PUBLISH;

            Business::query()->create([
                'category_id' => $this->resolveCategoryId($normalized, $place['category'] ?? null),
                'name' => $name,
                'slug' => Business::uniqueSlug($name),
                'address' => $this->nullableString($place['street'] ?? null),
                'city' => 'Jarinu',
                'state' => 'SP',
                'phone' => self::formatPhone($place['phone'] ?? null),
                'email' => filter_var($place['email'] ?? null, FILTER_VALIDATE_EMAIL) ?: null,
                'website' => self::cleanUrl($place['website'] ?? null),
                'facebook' => self::cleanUrl($place['facebook'] ?? null),
                'instagram' => self::cleanUrl($place['instagram'] ?? null),
                'latitude' => isset($place['lat']) ? (float) $place['lat'] : null,
                'longitude' => isset($place['lon']) ? (float) $place['lon'] : null,
                'overture_id' => $id,
                'source' => self::SOURCE,
                'status' => $published ? BusinessStatus::PUBLISHED : BusinessStatus::DRAFT,
                'is_claimed' => false,
            ]);

            $knownNames[$normalized] = true;
            $knownIds[$id] = true;
            $result[$published ? 'imported' : 'drafts']++;
        }

        return $result;
    }

    public static function cleanName(string $name): string
    {
        // Nomes do Facebook costumam vir com slogan: "Clínica X | Botox - Preenchimento..."
        $name = Str::before($name, ' | ');

        return Str::limit(Str::squish($name), 120, '');
    }

    public static function normalizeName(string $name): string
    {
        return Str::of($name)->ascii()->lower()->replaceMatches('/[^a-z0-9]+/', ' ')->squish()->value();
    }

    /**
     * Tira parâmetros de rastreamento (utm_*, fbclid...) e descarta URLs
     * inseguras ou longas demais para a coluna.
     */
    public static function cleanUrl(mixed $url): ?string
    {
        $url = Business::safeUrl(is_string($url) ? trim($url) : null);

        if ($url === null) {
            return null;
        }

        $query = parse_url($url, PHP_URL_QUERY);
        if (is_string($query)) {
            parse_str($query, $params);
            $params = array_filter(
                $params,
                fn ($key) => ! preg_match('/^(utm_|fbclid$|gclid$|igshid$|mibextid$)/', (string) $key),
                ARRAY_FILTER_USE_KEY,
            );
            $url = Str::before($url, '?').($params ? '?'.http_build_query($params) : '');
        }

        return strlen($url) <= 255 ? $url : null;
    }

    /**
     * "+5511993499024" vira "(11) 99349-9024".
     */
    public static function formatPhone(mixed $phone): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);

        if ($digits === '') {
            return null;
        }

        // 0800, 0300 e afins não têm DDD: mantém como veio.
        if (str_starts_with($digits, '0')) {
            return trim((string) $phone);
        }

        if (strlen($digits) > 11 && str_starts_with($digits, '55')) {
            $digits = substr($digits, 2);
        }

        return match (strlen($digits)) {
            11 => sprintf('(%s) %s-%s', substr($digits, 0, 2), substr($digits, 2, 5), substr($digits, 7)),
            10 => sprintf('(%s) %s-%s', substr($digits, 0, 2), substr($digits, 2, 4), substr($digits, 6)),
            default => trim((string) $phone),
        };
    }

    private function resolveCategoryId(string $normalizedName, mixed $category): ?int
    {
        $this->categoryIds ??= Category::query()->where('type', 'guide')->pluck('id', 'slug')->all();

        foreach (self::NAME_CATEGORY_PATTERNS as $pattern => $slug) {
            if (preg_match($pattern, $normalizedName) && isset($this->categoryIds[$slug])) {
                return $this->categoryIds[$slug];
            }
        }

        foreach (self::CATEGORY_MAP as $slug => $categories) {
            if (in_array($category, $categories, true)) {
                return $this->categoryIds[$slug] ?? null;
            }
        }

        return $this->categoryIds['outros'] ?? null;
    }

    private function nullableString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
