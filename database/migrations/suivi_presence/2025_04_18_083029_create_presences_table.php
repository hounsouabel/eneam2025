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
            $table->unsignedBigInteger('cours_id');
            $table->dateTime('date_presence'); 
            $table->string('status')->default('present'); 
            $table->string('qr_code')->nullable(); 
            $table->string('localisation')->nullable(); 
            $table->boolean('valide')->default(true); 

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('etudiant_id')
                ->references('id')
                ->on('etudiants') 
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('cours_id')
                ->references('id')
                ->on('cours')
                ->onUpdate('cascade')
                ->onDelete('cascade');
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
