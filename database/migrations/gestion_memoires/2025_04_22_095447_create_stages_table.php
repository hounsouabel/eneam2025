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
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->string('maitre_stage');
            $table->dateTime('date_debut');
            $table->dateTime('date_fin');
            $table->string('service');
            $table->string(column: 'contact_maitre_stage');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreignId('etudiant_id')
                    ->constrained('etudiants')
                    ->onUpdate('restrict')
                    ->onDelete('restrict');

            $table->foreignId('entreprise_id')
                ->constrained('entreprises')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            $table->foreignId('annee_id')
                ->constrained('annees')
                ->onUpdate('restrict')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stages');
    }
};
