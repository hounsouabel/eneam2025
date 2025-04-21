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
        Schema::create('parametres', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();  // Clé du paramètre (ex: "app_name", "maintenance_mode")
            $table->text('value')->nullable(); // Valeur (stockée en JSON si besoin de structures complexes)
            $table->string('type')->default('string'); // Type de données (string, boolean, integer, json, etc.)
            $table->string('group')->default('Generale'); // Groupe de paramètres (ex: "app", "email", "payment")
            $table->text('description')->nullable(); // Description optionnelle
            $table->timestamps();
            
            $table->softDeletes();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parametres');
    }
};
