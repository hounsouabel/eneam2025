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
        Schema::create('etat_cours', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('programmation_id');
    $table->date('date'); // Date spécifique du cours
    $table->enum('statut', ['confirme', 'annule'])->default('confirme');
    $table->timestamps();

    $table->foreign('programmation_id')
        ->references('id')
        ->on('programmations')
        ->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etat_cours');
    }};
