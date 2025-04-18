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
            $table->id();
            $table->string('nom');
            $table->string('type');
            $table->string('document')->nullable();
            $table->date('date');
            $table->boolean('isfinal')->default(false);
            $table->string('semestre');
            $table->string('decision');
            $table->string('annee_academique');
            $table->unsignedBigInteger('resultat_id');
            $table->foreign('resultat_id')->references('id')->on('resultats')->onDelete('cascade');
            $table->timestamps();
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
