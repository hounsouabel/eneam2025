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
    {        Schema::create('deliberation_notes', function (Blueprint $table) {
            $table->id();
            $table->json('notes')->nullable()->comment('Structure JSON contenant les notes et résultats de l\'étudiant');
            $table->string('matricule')->nullable()->comment('Numéro matricule de l\'étudiant');
            $table->unsignedBigInteger('annee_id')->nullable();
            $table->unsignedBigInteger('deliberation_id')->nullable();

            $table->foreign('matricule')->references('matricule')->on('etudiants')->onDelete('restrict');
            $table->foreign('annee_id')->references('id')->on('annees')->onDelete('restrict');
            $table->foreign('deliberation_id')->references('id')->on('deliberations')->onDelete('restrict');
            
            // Index pour optimiser les performances
            $table->index('matricule');
            $table->index('deliberation_id');
            $table->index('annee_id');
            
            // Un étudiant ne peut avoir qu'un seul enregistrement par délibération
            $table->unique(['matricule', 'deliberation_id']);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliberation_notes');
    }
};
