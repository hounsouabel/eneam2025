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
        Schema::create('resultats', function (Blueprint $table) {
            $table->id();
            $table->string('matricule_etudiant')->nullable(); // Ajouté
            $table->string('nom_etudiant')->nullable(); // Ajouté

            // Suppression des anciennes colonnes moins spécifiques
            // $table->float('moyenne_generale'); // Sera remplacé par moyenne_generale_annuelle
            // $table->integer('credits_obtenus'); // Sera remplacé par total_credits_valides_annuel
            // $table->integer('credits_cumules'); // Sera remplacé par total_credits_cumules
            // $table->integer('nombre_ue_validees'); // Sera remplacé par nombre_ue_valide_annuel
            // $table->string('decision'); // Sera remplacé par decision_annuelle

            $table->integer('nombre_ue_valide_annuel')->nullable(); // Nouveau
            $table->integer('total_credits_valides_annuel')->nullable(); // Nouveau
            $table->integer('nombre_ue_cumule')->nullable(); // Nouveau
            $table->integer('total_credits_cumules')->nullable(); // Nouveau
            $table->integer('nombre_ue_a_reprendre')->nullable(); // Nouveau
            $table->float('pourcentage_credit_valide')->nullable(); // Nouveau
            $table->float('moyenne_generale_annuelle')->nullable(); // Renommé et nullable
            $table->string('grade_ects')->nullable(); // Nouveau
            $table->string('decision_annuelle')->nullable(); // Renommé et nullable

            $table->unsignedBigInteger('user_id')->nullable(); // Rendu nullable
            $table->unsignedBigInteger('deliberation_id');
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('deliberation_id')->references('id')->on('deliberations')->onDelete('restrict');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resultats');
    }
};
