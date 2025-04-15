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
        Schema::create('deliberations', function (Blueprint $table) {
            $table->id(); // Clé primaire
            $table->string('nom'); // Nom de la délibération
            $table->string('type'); // Type de la délibération
            $table->string('document'); // Document associé
            $table->date('date'); // Date de la délibération
            $table->boolean('isfinal')->default(false); // Indique si la délibération est finale
            $table->string('semestre'); // Semestre concerné
            $table->string('decision'); // Décision prise
            $table->string('annee_academique'); // Année académique
            $table->timestamps(); // Colonnes created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliberations');
    }
};