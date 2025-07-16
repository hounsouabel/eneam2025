<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('soutenances', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->time('heure');
            
            $table->enum('statut', [
                'Planifiée', // la soutenance a été plannifiée
                'Validée', // la date de soutennace a été validée par les partie prenantes
                'Reportée', // la date de la soutennace a été modifiée après validation
                'A Reprendre', // la soutenance doit être reprise pour une raison ou une autre
            ])->default('Planifiée');

            $table->foreignId('etudiant_id')
                ->constrained('etudiants')
                ->restrictOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('salle_id')
                ->constrained('salles')
                ->restrictOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('session_id')
                ->nullable()
                ->constrained('sessions_soutenance')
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
