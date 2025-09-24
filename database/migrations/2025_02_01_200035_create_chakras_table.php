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
        Schema::create('chakras', function (Blueprint $table) {
            $table->id();
            $table->string('name_en')->unique();
            $table->string('name_es')->unique();
            $table->string('alt_name')->unique();
            $table->text('description_en');
            $table->text('description_es');
            $table->text('location_en');
            $table->text('location_es');
            $table->text('shape_en');
            $table->text('shape_es');
            $table->text('element_en');
            $table->text('element_es');
            $table->text('colour_en');
            $table->text('colour_es');
            $table->text('lotus_petal');
            $table->text('animal_en');
            $table->text('animal_es');
            $table->text('mantra');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chakras');
    }
};
