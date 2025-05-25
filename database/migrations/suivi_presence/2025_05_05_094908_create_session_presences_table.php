<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('session_presences', function (Blueprint $table) {
        $table->id();
        $table->string('session_id')->unique(); // UUID ou identifiant unique
        $table->string('titre');
        $table->text('description')->nullable();
        $table->dateTime('date_debut');
        $table->dateTime('date_fin');
        $table->boolean('enable_export')->default(false);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('session_presences');
    }
};
