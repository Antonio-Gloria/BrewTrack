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
        Schema::create('usuario_tarjetas', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tarjeta_id')->nullable();
            $table->foreign('tarjeta_id')->references('id')->on('tarjetas');

            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->foreign('usuario_id')->references('id')->on('usuarios');

            $table->string('alias_tarjeta', 50); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario_tarjetas');
    }
};
