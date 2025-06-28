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
        Schema::create('deliberations', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->nullable();
            $table->date('debut_reclamation')->nullable();
            $table->date('fin_reclamation')->nullable();
            $table->boolean('isPublier')->default(false)->nullable();
            $table->enum('semestre', ['0','1','2',''])->nullable(true)->default('');
    
            $table->unsignedBigInteger('annee_id');

            $table->foreign('annee_id')->references('id')->on('annees')->onDelete('restrict');

            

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
        Schema::dropIfExists('deliberations');
    }
};
