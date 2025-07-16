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
        Schema::create('programmations_rattrapages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('ufr_id');
            $table->unsignedBigInteger('annee_id');
            $table->unsignedBigInteger('classe_id');
            $table->integer('semestre')->nullable();
            $table->string('code_ue')->nullable();
            $table->unsignedBigInteger('ue_id');
            $table->integer('credit')->nullable();
            $table->string('montant')->nullable();

            $table->unsignedBigInteger('contrat_id')->nullable();
            $table->string('code_ecue')->nullable();
            $table->unsignedBigInteger('ecue')->nullable();
            $table->unsignedBigInteger('enseignant')->nullable();
            $table->integer('heure_theorique')->nullable();
            $table->integer('heure_execute')->nullable();
            $table->integer('etat')->default(0);
            $table->time('plage_debut')->nullable();
            $table->time('plage_fin')->nullable();
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->datetime('date_composition')->nullable();
            $table->string('salle')->nullable();

            $table->string('slug')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('ufr_id')
                ->references('id')
                ->on('ufrs')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            $table->foreign('classe_id')
                ->references('id')
                ->on('classes')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            $table->foreign('annee_id')
                ->references('id')
                ->on('annees')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            $table->foreign('ue_id')
                ->references('id')
                ->on('ues')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            $table->foreign('contrat_id')
                ->references('id')
                ->on('contrats')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            $table->foreign('ecue')
                ->references('id')
                ->on('ecues')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            $table->foreign('enseignant')
                ->references('id')
                ->on('users')
                ->onUpdate('restrict')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programmations_rattrapages');
    }
};
