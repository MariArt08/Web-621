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
        Schema::create('seccion_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seccion_id')->constrained('secciones')->unique();
            $table->decimal('area_sin_preparar', 10, 2)->default(0);
            $table->decimal('area_preparada', 10, 2)->default(0);
            $table->decimal('area_sembrada', 10, 2)->default(0);
            $table->decimal('area_disponible', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seccion_areas');
    }
};
