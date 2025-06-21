<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('deliberations', function (Blueprint $table) {
            // Ajouter une contrainte unique pour éviter les doublons par classe/année/semestre/type
            // mais permettre l'écrasement programmatique
            $table->index(['annee_id', 'semestre'], 'deliberations_annee_semestre_index');
        });
        
        // Nous gérerons l'unicité en code plutôt qu'en contrainte DB 
        // pour permettre l'écrasement contrôlé
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deliberations', function (Blueprint $table) {
            $table->dropIndex('deliberations_annee_semestre_index');
        });
    }
};