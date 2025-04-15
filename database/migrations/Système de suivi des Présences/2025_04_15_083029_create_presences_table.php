<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePresencesTable extends Migration
{
    public function up()
    {
        Schema::create('presences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id') 
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->foreignId('cour_id')
                  ->constrained('cours')
                  ->onDelete('cascade');
            $table->dateTime('date');
            $table->boolean('est_validee')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('presences');
    }
}
