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
        Schema::create('soutenances', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->time('heure');
            // $table->time('debut_creneau');
            // $table->time('fin_creneau');
            $table->enum('statut', ['Planifiée', 'Confirmée', 'Terminée', 'Validée', 'Reportée', 'A Reprendre']);

            $table->foreignId('binome_id')
                ->constrained('binomes')
                ->restrictOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('salle_id')
                ->constrained('salles')
                ->restrictOnUpdate()
                ->restrictOnDelete();
            
            $table->foreignId('annee_id')
                ->nullable()
                ->constrained('annees')
                ->restrictOnUpdate()
                ->restrictOnDelete();

        

            $table->foreignId('president_id')
                ->constrained('users', 'id')
                ->restrictOnUpdate()
                ->restrictOnDelete();

                $table->foreignId('vice_president_id')
                ->nullable()
                ->constrained('users', 'id')
                ->restrictOnUpdate()
                ->restrictOnDelete();

                $table->foreignId('examinateur_id')
                ->nullable()
                ->constrained('users', 'id')
                ->restrictOnUpdate()
                ->restrictOnDelete();

                $table->foreignId('rapporteur_id')
                ->nullable()
                ->constrained('users', 'id')
                ->restrictOnUpdate()
                ->restrictOnDelete();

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
        Schema::dropIfExists('soutenances');
    }
};
