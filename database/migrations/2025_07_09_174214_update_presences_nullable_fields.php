<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('presences', function (Blueprint $table) {
            $table->unsignedBigInteger('ecue_id')->nullable()->change();
            $table->string('status')->nullable()->change(); // Optionnel
        });
    }

    public function down(): void
    {
        Schema::table('presences', function (Blueprint $table) {
            $table->unsignedBigInteger('ecue_id')->nullable(false)->change();
            $table->string('status')->nullable(false)->change(); // Optionnel
        });
    }
};
