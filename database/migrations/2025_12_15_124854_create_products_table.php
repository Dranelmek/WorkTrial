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
        // original
        // Schema::create('products', function (Blueprint $table) {
        //     $table->id();
        //     $table->integer('manufacturer_id');
        //     $table->integer('material_id');
        //     $table->string('name', 20);
        //     $table->string('colour', 10);
        //     $table->string('size', 5);
        //     $table->integer('price');
        //     $table->foreign('manufacturer_id')->references('id')->on('manufacturers')->onDelete('cascade');
        //     $table->foreign('material_id')->references('id')->on('materials')->onDelete('cascade');
        // });

        // new
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manufacturer_id')->constrained()->onUpdate('cascade')->onDelete('cascade');;
            $table->foreignId('material_id')->constrained()->onUpdate('cascade')->onDelete('cascade');;
            $table->string('name', 20);
            $table->string('colour', 10);
            $table->string('size', 5);
            $table->integer('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
