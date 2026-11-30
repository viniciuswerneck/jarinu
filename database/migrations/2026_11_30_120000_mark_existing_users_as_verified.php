<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * A verificação de e-mail passou a ser exigida depois que estas contas
     * existiam: elas ficam como verificadas para ninguém ser bloqueado.
     */
    public function up(): void
    {
        DB::table('users')
            ->whereNull('email_verified_at')
            ->update(['email_verified_at' => DB::raw('COALESCE(created_at, CURRENT_TIMESTAMP)')]);
    }

    public function down(): void
    {
        // Não há como saber quais contas eram não verificadas antes.
    }
};
