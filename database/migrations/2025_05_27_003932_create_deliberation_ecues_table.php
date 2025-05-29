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
        Schema::create('deliberation_ecues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deliberation_ue_id')->constrained('deliberation_ues')->onDelete('cascade');
            $table->string('nom'); // Nom de l'ECUE
            // Ajoutez ici d'autres colonnes si nécessaire
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliberation_ecues');
    }
};
