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
            $table->string('type')->nullable();
            $table->string('document');
            $table->date('date');
            $table->boolean('isfinal')->default(false);
            $table->string('departement')->nullable(); // Ajouté
            $table->string('option')->nullable();    // Ajouté
            $table->string('niveau')->nullable();      // Ajouté         

            $table->unsignedBigInteger('annee_id');
          
            $table->unsignedBigInteger('classe_id');


          
            $table->foreign('annee_id')->references('id')->on('annees')->onDelete('restrict');
            $table->foreign('classe_id')->references('id')->on('classes')->onDelete('restrict');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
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
