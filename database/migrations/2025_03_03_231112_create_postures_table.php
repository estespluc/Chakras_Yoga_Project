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
        Schema::create('postures', function (Blueprint $table) {
            $table->id();
            $table->enum('type',['consecration','warm_up','regular','relaxation','meditation']);
            $table->string('name_en')->unique();
            $table->string('name_es')->unique();
            $table->text('description_en');
            $table->text('description_es');
            $table->string('image');
            $table->integer('order');
            $table->integer('min_time');
            $table->integer('opt_time')->nullable($value=true);
            $table->text('awareness_en');
            $table->text('awareness_es');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postures');
    }
};
