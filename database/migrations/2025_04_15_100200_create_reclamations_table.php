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
        Schema::create('reclamations', function (Blueprint $table) {
            $table->bigIncrements('id'); // Ajout de la colonne id comme clé primaire
            $table->unsignedBigInteger('user_id'); // Clé étrangère vers la table users
            $table->unsignedBigInteger('formulaire_id'); // Clé étrangère vers la table formulaires

            // Définir la clé primaire composée (optionnel)
            $table->unique(['user_id', 'formulaire_id']);

            // Ajouter la colonne statut
            $table->enum('statut', ['en cours de révision', 'acceptée', 'refusée'])
                ->default('en cours de révision'); // Valeur par défaut

            // Clé étrangère vers la table users
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onUpdate('restrict')
                ->onDelete('cascade');

            // Clé étrangère vers la table formulaires
            $table->foreign('formulaire_id')
                ->references('id')
                ->on('formulaires')
                ->onUpdate('restrict')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reclamations');
    }
};