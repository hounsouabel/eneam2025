<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */    public function up(): void
    {
        Schema::table('resultats', function (Blueprint $table) {
            // Renommage des colonnes existantes pour utiliser le nouveau format
            // Nous allons d'abord vérifier si les nouvelles colonnes existent déjà
            if (!Schema::hasColumn('resultats', 'nbre_ue_valide')) {
                $table->renameColumn('nombre_ue_valide_annuel', 'nbre_ue_valide');
            }
            
            if (!Schema::hasColumn('resultats', 'nbre_credits_valide')) {
                $table->renameColumn('total_credits_valides_annuel', 'nbre_credits_valide');
            }
            
            if (!Schema::hasColumn('resultats', 'nbre_ue_cumule')) {
                $table->renameColumn('nombre_ue_cumule', 'nbre_ue_cumule');
            }
            
            if (!Schema::hasColumn('resultats', 'nbre_credits_cumules')) {
                $table->renameColumn('total_credits_cumules', 'nbre_credits_cumules');
            }
            
            if (!Schema::hasColumn('resultats', 'moyenne_annuelle')) {
                $table->renameColumn('moyenne_generale_annuelle', 'moyenne_annuelle');
            }
            
            if (!Schema::hasColumn('resultats', 'decision')) {
                $table->renameColumn('decision_annuelle', 'decision');
            }
            
            // Ajout des colonnes supplémentaires pour les résultats semestriels
            $table->float('moyenne_semestre')->nullable()->after('nbre_credits_cumules')->comment('Moyenne du semestre');
            $table->integer('total_credits_semestre')->nullable()->after('moyenne_semestre')->comment('Total des crédits du semestre');
            $table->string('decision_jury')->nullable()->after('total_credits_semestre')->comment('Décision du jury pour le semestre');
            $table->string('session_exam')->nullable()->after('decision_jury')->comment('Session d\'examen');
        });
    }

    /**
     * Reverse the migrations.
     */    public function down(): void
    {
        Schema::table('resultats', function (Blueprint $table) {
            // Supprimer les colonnes ajoutées
            $table->dropColumn([
                'moyenne_semestre',
                'total_credits_semestre',
                'decision_jury',
                'session_exam'
            ]);
            
            // Restaurer les noms des colonnes d'origine
            $table->renameColumn('nbre_ue_valide', 'nombre_ue_valide_annuel');
            $table->renameColumn('nbre_credits_valide', 'total_credits_valides_annuel');
            $table->renameColumn('nbre_ue_cumule', 'nombre_ue_cumule');
            $table->renameColumn('nbre_credits_cumules', 'total_credits_cumules');
            $table->renameColumn('moyenne_annuelle', 'moyenne_generale_annuelle');
            $table->renameColumn('decision', 'decision_annuelle');
        });
    }
};
