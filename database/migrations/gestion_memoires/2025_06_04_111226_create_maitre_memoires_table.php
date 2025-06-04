<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maitre_memoires', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('partner_id')->nullable();
            $table->string('thesis_topic')->nullable();
            $table->timestamps();

            $table->foreign('partner_id')->references('id')->on('maitre_memoires')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maitre_memoires');
    }
};