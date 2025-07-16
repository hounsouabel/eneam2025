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
        Schema::create('formulaires', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nom')->nullable();
            $table->string('prenom')->nullable();
            $table->string('matricule')->nullable();
            $table->date('date_delibaration')->nullable();
            $table->date('date_demande')->nullable();
            $table->string('type_reclamation')->nullable();
            $table->string('matiere')->nullable();
            $table->string('note_avant')->nullable();
            $table->string('note_apres')->nullable();
            $table->string('probleme')->nullable();
            $table->string('decision_jury')->nullable();
            $table->string('semestre_concerne')->nullable();
            $table->string('annee')->nullable();
            $table->string('classe')->nullable();
            $table->string('statut', 255)->nullable()->default('En cours de révision');
            $table->string('is_publie', 255)->nullable()->default('0');
            $table->string('qr_code_path')->nullable(); // Nouveau champ pour le QR code
            $table->string('qr_code_token', 50)->nullable()->unique(); // Token unique pour le QR code
            $table->string('qr_code_data')->nullable(); // Données du QR code
            $table->unsignedBigInteger('etudiant_id')->nullable(); // Clé étrangère vers la table users
            $table->unsignedBigInteger('user_id')->nullable(); // Clé étrangère vers la table users
            $table->unsignedBigInteger('deliberation_id')->nullable(); // Clé étrangère vers deliberations
            $table->string('slug')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Clé étrangère vers la table users
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            // Clé étrangère vers la table deliberations
            $table->foreign('deliberation_id')
                ->references('id')
                ->on('deliberations')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            // Clé étrangère vers la table users pour l'étudiant
            $table->foreign('etudiant_id')
                ->references('id')
                ->on('etudiants')
                ->onUpdate('restrict')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formulaires');
    }
};