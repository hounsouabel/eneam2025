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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id(); // Clé primaire
            $table->foreignId('user_id') // Clé étrangère vers la table users
                ->constrained('users')
                ->onDelete('cascade');
            $table->string('intitule')->nullable(); // Intitulé de la notification
            $table->text('contenu'); // Contenu de la notification
            $table->string('lien_associe')->nullable(); //peut-etre ajouter un attribut pour un lien???
            $table->unsignedBigInteger('created_by')->nullable(); // Utilisateur ayant créé la notification
            $table->unsignedBigInteger('updated_by')->nullable(); // Utilisateur ayant mis à jour la notification
            $table->unsignedBigInteger('deleted_by')->nullable(); // Utilisateur ayant supprimé la notification
            $table->timestamps(); // Colonnes created_at et updated_at
            $table->softDeletes(); // Colonne deleted_at pour la suppression logique
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};