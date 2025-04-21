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
            $table->date('date_demande')->nullable();
            $table->string('type_reclamation')->nullable();
            $table->string('probleme')->nullable();
            $table->string('decision_jury')->nullable();
            $table->string('semestre_concerne')->nullable();
            $table->string('annee')->nullable();
            $table->string('quittance')->nullable();
            $table->unsignedBigInteger('user_id')->nullable(); // Clé étrangère vers la table users
            $table->unsignedBigInteger('deliberation_id')->nullable(); // Clé étrangère vers deliberations
            $table->unsignedBigInteger('annee_id')->nullable(); // Clé étrangère vers annee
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

            // Clé étrangère vers la table classes
            $table->foreign('classe_id')
                ->references('id')
                ->on('classes')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            // Clé étrangère vers la table annees
            $table->foreign('annee_id')
                ->references('id')
                ->on('annees')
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