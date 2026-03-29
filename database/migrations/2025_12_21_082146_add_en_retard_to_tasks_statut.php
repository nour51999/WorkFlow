<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE tasks 
            MODIFY statut ENUM(
                'a_faire',
                'en_cours',
                'en_attente',
                'terminee',
                'annulee',
                'en_retard'
            ) NOT NULL DEFAULT 'a_faire'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE tasks 
            MODIFY statut ENUM(
                'a_faire',
                'en_cours',
                'en_attente',
                'terminee',
                'annulee'
            ) NOT NULL DEFAULT 'a_faire'
        ");
    }
};
