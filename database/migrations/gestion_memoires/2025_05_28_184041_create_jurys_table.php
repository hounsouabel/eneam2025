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
        Schema::create('jurys', function (Blueprint $table) {
            $table->id();
            $table->string('nom');

            $table->enum('statut', [
                'Validé',
                'À valider'
            ]);

            $table->foreignId('cycle_id')
                ->nullable()
                ->constrained('cycles', 'id')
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
        Schema::dropIfExists('jurys');
    }
};
