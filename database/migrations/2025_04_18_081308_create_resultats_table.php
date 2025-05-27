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
            $table->string('nom_etudiant')->nullable(); // Ajouté            // Colonnes pour les résultats globaux (après les UEs)
            // Utilisation des noms exacts comme définis dans DeliberationImport::GLOBAL_RESULT_COLUMNS
            $table->integer('nbre_ue_valide')->nullable()->comment('Nombre d\'UE validées');
            $table->integer('nbre_credits_valide')->nullable()->comment('Nombre de crédits validés');
            $table->integer('nbre_ue_cumule')->nullable()->comment('Nombre d\'UE cumulées');
            $table->integer('nbre_credits_cumules')->nullable()->comment('Nombre de crédits cumulés');
            $table->integer('nbre_ue_a_reprendre')->nullable()->comment('Nombre d\'UE à reprendre');
            $table->float('pourcentage_credit_valide')->nullable()->comment('Pourcentage de crédits validés');
            $table->float('moyenne_annuelle')->nullable()->comment('Moyenne annuelle');
            $table->string('grade_ects')->nullable()->comment('Grade ECTS');
            $table->string('decision')->nullable()->comment('Décision du jury');
            
            // Colonnes pour les résultats semestriels (informations supplémentaires)
            $table->float('moyenne_semestre')->nullable()->comment('Moyenne du semestre');
            $table->integer('total_credits_semestre')->nullable()->comment('Total des crédits du semestre');
            $table->string('decision_jury')->nullable()->comment('Décision du jury pour le semestre');
            $table->string('session_exam')->nullable()->comment('Session d\'examen');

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
