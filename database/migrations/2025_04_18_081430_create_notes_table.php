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
            $table->boolean('isRattrapage')->default(false);
            $table->integer('semestre');
            $table->string('code_ue');
            $table->string('code_ecue1')->nullable();
            $table->decimal('note_ecue1', 4, 2)->nullable();
            $table->string('code_ecue2')->nullable();  
            $table->decimal('note_ecue2', 4, 2)->nullable();
            $table->decimal('moyenne_ue', 4, 2);

            $table->unsignedBigInteger('resultat_id');
            $table->foreign('resultat_id')->references('id')->on('resultats')->onDelete('restrict');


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
