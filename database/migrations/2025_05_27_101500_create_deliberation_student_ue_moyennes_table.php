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
        Schema::create('deliberation_student_ue_moyennes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resultat_id')->constrained('resultats')->onDelete('cascade');
            $table->foreignId('deliberation_ue_id')->constrained('deliberation_ues')->onDelete('cascade');
            $table->float('moyenne')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliberation_student_ue_moyennes');
    }
};
