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
        Schema::create('codigo_qrs', function (Blueprint $table) {
            $table->id();
            $table->string('url', 255);
            $table->string('nombre', 255);
            $table->text('descripcion');
            $table->text('recomendacion');
            $table->string('imagen', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('codigo_qrs');
    }
};
