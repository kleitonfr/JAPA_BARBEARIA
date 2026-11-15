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
        Schema::create('horarios_funcionamento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barbearia_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('dia_semana'); // 1 = segunda, 7 = domingo
            $table->time('abre_as'); // H:i:s
            $table->time('fecha_as');
            $table->timestamps();

            $table->unique(['barbearia_id', 'dia_semana']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horarios_funcionamento');
    }
};
