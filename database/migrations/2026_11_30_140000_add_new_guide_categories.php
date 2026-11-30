<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Categorias criadas para esvaziar "Outros" (indústrias, lojas, sítios e
     * entidades vindos da importação do Overture).
     *
     * @var array<string, string>
     */
    private const CATEGORIES = [
        'industria' => 'Indústria',
        'lojas-e-presentes' => 'Lojas e Presentes',
        'sitios-e-chacaras' => 'Sítios e Chácaras',
        'associacoes-e-entidades' => 'Associações e Entidades',
    ];

    public function up(): void
    {
        foreach (self::CATEGORIES as $slug => $name) {
            $exists = DB::table('categories')->where('type', 'guide')->where('slug', $slug)->exists();

            if (! $exists) {
                DB::table('categories')->insert([
                    'name' => $name,
                    'slug' => $slug,
                    'type' => 'guide',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('categories')
            ->where('type', 'guide')
            ->whereIn('slug', array_keys(self::CATEGORIES))
            ->whereNotExists(fn ($query) => $query->selectRaw('1')->from('businesses')->whereColumn('businesses.category_id', 'categories.id'))
            ->delete();
    }
};
