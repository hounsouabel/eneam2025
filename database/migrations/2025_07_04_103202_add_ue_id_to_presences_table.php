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
        Schema::table('presences', function (Blueprint $table) {
            $table->unsignedBigInteger('ue_id')->nullable()->after('cours_id');

            $table->foreign('ue_id')
                ->references('id')
                ->on('ues')
                ->onUpdate('cascade')
                ->onDelete('set null'); // On garde la présence même si l'UE est supprimée
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('presences', function (Blueprint $table) {
            $table->dropForeign(['ue_id']);
            $table->dropColumn('ue_id');
        });
    }
};
