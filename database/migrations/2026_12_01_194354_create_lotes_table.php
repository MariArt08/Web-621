<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finca_id')->constrained('fincas');
            $table->string('codigo', 50);
            $table->string('nombre', 150);
            $table->decimal('area_total', 10, 2);
            $table->boolean('estado')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['finca_id', 'codigo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};
