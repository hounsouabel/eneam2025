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
        Schema::create('presences', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('etudiant_id');
            $table->unsignedBigInteger('ecue_id')->nullable(); // <- Le cours est lié à l'ECUE dans le cahier
            $table->unsignedBigInteger('session_id')->nullable();
            $table->dateTime('date_presence');
            $table->string('status')->nullable()->default('en attente');
            $table->string('qr_code')->nullable();
            $table->string('localisation')->nullable();
            $table->boolean('valide')->default(false);

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('etudiant_id')
                ->references('id')->on('etudiants')
                ->onUpdate('cascade')->onDelete('cascade');

            $table->foreign('ecue_id')
                ->references('id')->on('ecues')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presences');
    }
};
