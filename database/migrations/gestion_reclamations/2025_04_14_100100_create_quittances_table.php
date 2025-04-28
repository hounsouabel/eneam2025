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
    Schema::create('quittances', function (Blueprint $table) {
        $table->id();
        $table->string('file_path'); // Chemin du fichier quittance
        $table->string('reference')->nullable(); // Référence extraite
        $table->string('payer_name')->nullable(); // Nom du payeur
        $table->decimal('amount', 10, 2)->nullable(); // Montant
        $table->boolean('is_valid')->default(false); // Authenticité
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quittances');
    }
};
