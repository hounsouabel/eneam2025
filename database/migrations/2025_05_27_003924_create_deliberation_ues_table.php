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
        Schema::create('deliberation_ues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deliberation_id')->constrained('deliberations')->onDelete('cascade');
            $table->string('nom'); // Nom de l'UE
            $table->string('code_ue')->nullable(); // Code de l'UE (tel que dans le fichier)
            $table->string('semestre'); // Semestre (ex: "SEMESTRE 1")
            // Ajoutez ici d'autres colonnes si nécessaire (ex: crédits de l'UE)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliberation_ues');
    }
};
