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
        Schema::create('memoires', function (Blueprint $table) {
            $table->id();
            $table->string('theme');
            $table->text('resume');
            $table->string('mots_cles');
            $table->enum('statut',['en cours','soumis', 'soutenu','en correction','valid\u00E9', 'publié']);
            
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreignId('binome_id')
                ->constrained('binomes')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            $table->foreignId('fichier_id')
                ->nullable()
                ->constrained('fichiers')
                ->onUpdate('restrict')
                ->onDelete('restrict');
       
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('memoires');
    }
};
