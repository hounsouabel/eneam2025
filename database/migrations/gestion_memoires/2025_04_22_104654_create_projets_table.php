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
        Schema::create('projets', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description_sommaire')->nullable();
            $table->text('problematique')->nullable();
            $table->text('objectifs')->nullable();
            $table->text('methodologie_envisagee')->nullable();
            $table->text('besoins_specifiques')->nullable();
            $table->enum('statut_validation', ['en attente', 'valide', 'refuse'])->default('en attente'); 
            $table->timestamps();

            $table->foreignId('fichier_id')
                ->nullable()
                ->constrained('fichiers')
                ->onUpdate('restrict')
                ->onDelete('restrict');
                
            $table->softDeletes();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->foreignId('binome_id')
                    ->constrained('binomes')
                    ->onUpdate('restrict')
                    ->onDelete('restrict')
            ; 

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projets');
    }
};