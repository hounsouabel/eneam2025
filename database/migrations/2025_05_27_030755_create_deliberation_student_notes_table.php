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
        Schema::create('deliberation_student_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resultat_id')->constrained('resultats')->onDelete('cascade');
            $table->foreignId('deliberation_ecue_id')->constrained('deliberation_ecues')->onDelete('cascade');
            $table->decimal('note', 4, 2)->nullable(); // Permet des notes comme 12.50, nullable si une note peut être absente
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliberation_student_notes');
    }
};
