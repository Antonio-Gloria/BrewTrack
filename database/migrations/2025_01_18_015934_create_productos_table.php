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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('categoria_id')->nullable();
            $table->foreign('categoria_id')->references('id')->on('categorias');

            $table->unsignedBigInteger('codigo_qr_id')->nullable();
            $table->foreign('codigo_qr_id')->references('id')->on('codigo_qrs');

            $table->string('nombre', 150);
            $table->string('descripcion', 250);
            $table->decimal('precio', 10,2);
            $table->decimal('unidades', 8,2);
            $table->string('unidad_medida');
            $table->boolean('opcion_bebida');
            $table->string('imagen', 255);
            $table->boolean('estado')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
