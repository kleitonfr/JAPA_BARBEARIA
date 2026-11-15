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
        Schema::create('clientes', function (Blueprint $table) {

            $table->uuid('id')->primary();
            $table->foreignId('barbearia_id')->constrained('barbearias')->restrictOnDelete();
            $table->string('nome');
            $table->string('telefone');
            $table->dateTime('ultima_visita')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->string('telefone_ativo')
                ->nullable()
                ->storedAs('
            CASE WHEN deleted_at IS NULL THEN telefone ELSE NULL END
            ');

            $table->unique(['barbearia_id', 'telefone_ativo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
