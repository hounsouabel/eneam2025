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
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->string('isRattrapage')->nullable();
            $table->string('code_ue');
            $table->string('code_ecue1');
            $table->integer('note_ecue1');
            $table->string('code_ecue2')->nullable();  
            $table->integer('note_ecue2')->nullable();
            $table->float('moyenne_ue');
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
        Schema::dropIfExists('notes');
    }
};
