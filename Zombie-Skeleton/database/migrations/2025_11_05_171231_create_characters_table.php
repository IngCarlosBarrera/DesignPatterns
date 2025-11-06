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
        Schema::create('Characters', function (Blueprint $table) {
            //indicando el tipo de variable y su nombre
            $table->id();
            $table->string('type');
            $table->integer('level');
            $table->string('attack');
            $table->string('speed_attack'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('characters');
    }
};
