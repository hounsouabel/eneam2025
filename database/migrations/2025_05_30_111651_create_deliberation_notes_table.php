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
        Schema::create('deliberation_notes', function (Blueprint $table) {
            $table->id();
            $table->json('notes')->nullable();
            $table->unsignedBigInteger('matricule_id')->nullable();
            $table->unsignedBigInteger('annee_id')->nullable();
            $table->unsignedBigInteger('deliberation_id')->nullable();

            $table->foreign('matricule_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('annee_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('deliberation_id')->references('id')->on('deliberations')->onDelete('restrict');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliberation_notes');
    }
};
