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
        Schema::create('dias_fechado', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barbearia_id')->constrained()->restrictOnDelete();
            $table->date('data_inicio'); // Y-m-d
            $table->date('data_fim');
            $table->string('motivo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dias_fechado');
    }
};
