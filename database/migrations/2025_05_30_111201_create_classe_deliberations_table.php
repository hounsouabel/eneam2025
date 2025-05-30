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
        Schema::create('classe_deliberations', function (Blueprint $table) {
            $table->id();
            $table->string('document')->nullable();
            $table->unsignedBigInteger('deliberation_id')->nullable();
            $table->unsignedBigInteger('classe_id')->nullable();


            $table->foreign('deliberation_id')->references('id')->on('deliberations')->onDelete('restrict');
            $table->foreign('classe_id')->references('id')->on('classes')->onDelete('restrict');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classe_deliberations');
    }
};
