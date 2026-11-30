<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Complementa a migration anterior: páginas salvas pelo editor do admin
     * têm quebras de linha \r\n, então o rodapé "Fontes" não casava com o
     * texto exato. Aqui ele é removido com qualquer quebra de linha.
     */
    public function up(): void
    {
        DB::table('pages')->select(['id', 'body'])->orderBy('id')->each(function (object $page): void {
            $body = (string) $page->body;

            $body = preg_replace(
                '/(\R)*-{3,}(\R)+\*Fontes: \[Prefeitura de Jarinu[^\r\n]*\*[ \t]*(\R)*\z/u',
                '',
                $body,
            ) ?? $body;

            $body = str_replace(
                '— uma tradução que, segundo a própria Prefeitura, hoje é questionada.',
                '— uma tradução que hoje é questionada.',
                $body,
            );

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
