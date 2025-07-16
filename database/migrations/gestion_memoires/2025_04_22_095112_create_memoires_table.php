<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('memoires', function (Blueprint $table) {
            $table->id();
            $table->string('auteur')->nullable();
            $table->string(column: 'encadreur')->nullable();
            
            $table->string('theme');
            $table->text('resume');
            $table->string('mots_cles');
            $table->enum('statut',['En cours','Soumis', 'Soutenu','En correction','Validé', 'Publié'])->default('Soumis');
            //$table->decimal('note_finale','4','2')->nullable();
            
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            if (DB::connection()->getDriverName() === 'mysql') {
                $table->integer('annee')->nullable()->generatedAs('YEAR(created_at)')->stored();
            } elseif (DB::connection()->getDriverName() === 'pgsql') {
                $table->integer('annee')->nullable()->storedAs('EXTRACT(YEAR FROM created_at)')->stored();
            } else {
                $table->integer('annee')->nullable(); // if not MySQL/PostgreSQL
            }

            $table->foreignId('binome_id')
                ->nullable()
                ->constrained('binomes')
                ->onUpdate('restrict')
                ->onDelete('restrict');

            $table->foreignId('fichier_id')
                ->nullable()
                ->constrained('fichiers')
                ->onUpdate('restrict')
                ->onDelete('restrict');
       
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('memoires');
    }
};
