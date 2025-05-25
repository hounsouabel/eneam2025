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
        Schema::create('resultats', function (Blueprint $table) {
            $table->id();
            $table->float('moyenne_generale');
            $table->integer('credits_obtenus');
            $table->integer('credits_cumules');
            $table->integer('nombre_ue_validees');
            $table->string('decision');

            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('deliberation_id');
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('deliberation_id')->references('id')->on('deliberations')->onDelete('restrict');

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
        Schema::dropIfExists('resultats');
    }
};
