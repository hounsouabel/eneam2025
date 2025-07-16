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
        Schema::create('sessions_soutenance', function (Blueprint $table) {
            $table->id();
            // Nom ou titre de la session (ex: "Session Août 2025 Licence", "Session Spéciale Master")
            $table->string('nom')->unique();

            // Dates de la session
            $table->date('date_debut_session')->nullable();
            $table->date('date_fin_session')->nullable();

            // Dates pour le dépôt de mémoire
            $table->date('date_debut_depot_memoire'); 
            $table->date('date_fin_depot_memoire');   

            // Attribut pour l'année académique de la session (ex: 2024-2025)
            $table->string('annee_id')->nullable();

            // Clé étrangère vers la table des cycles si une session est liée à un cycle spécifique
            // Par exemple, une session peut être pour les licences, une autre pour les masters.
            $table->foreignId('cycle_id')->constrained('cycles')->onDelete('restrict');

            $table->timestamps(); 
            $table->softDeletes(); 
            // Pour la traçabilité
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions_soutenance');
    }
};
