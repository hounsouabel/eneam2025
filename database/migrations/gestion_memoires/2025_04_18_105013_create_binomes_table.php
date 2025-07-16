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
        Schema::create('binomes', function (Blueprint $table) {
            $table->id();
            $table->enum('statut_attribution', ['en attente', 'attribué', 'réassigné'])->default('en attente');

            $table->foreignId('etudiant1_id')
                ->constrained('etudiants')
                ->restrictOnUpdate()
                ->restrictOnDelete()
            ;

            $table->foreignId('etudiant2_id')
                ->nullable()
                ->constrained('etudiants')
                ->restrictOnUpdate()
                ->restrictOnDelete()
            ;

            $table->foreignId('choix_professeur_1_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnUpdate()
                ->restrictOnDelete()
            ;

            $table->foreignId('choix_professeur_2_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnUpdate()
                ->restrictOnDelete()
            ;

            $table->foreignId('choix_professeur_3_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnUpdate()
                ->restrictOnDelete()
            ;

            $table->foreignId('maitre_memoire_attribue_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnUpdate()
                ->restrictOnDelete()
            ;

            $table->timestamps();
            $table->softDeletes();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('binomes');
    }
};
