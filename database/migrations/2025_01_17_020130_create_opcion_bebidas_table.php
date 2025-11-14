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
        Schema::create('opcion_bebidas', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_tipo_leche')->nullable();
            $table->foreign('id_tipo_leche')->references('id')->on('tipo_leches');

            $table->unsignedBigInteger('id_tamaño_bebidas')->nullable();
            $table->foreign('id_tamaño_bebidas')->references('id')->on('tamaño_bebidas');

            $table->text('notas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opcion_bebidas');
    }
};
