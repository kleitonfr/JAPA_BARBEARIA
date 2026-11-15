<?php

namespace App\Models;

use Database\Factories\ServicoFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Servico extends Model
{
    /** @use HasFactory<ServicoFactory> */
    use HasFactory;

    protected $fillable = [
        'barbearia_id',
        'nome',
        'descricao',
        'duracao_minutos',
        'preco_centavos',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'duracao_minutos' => 'integer',
        'preco_centavos' => 'integer',
    ];

    // o $attribute é um array onde o Eloquent guarda tudo que sabe sobre o registro.
    // Ex: agora ele sabe que caso 'ativo' não seja informado, por padrão ele vai ser 'true'.
    protected $attributes = [
        'ativo' => true,
    ];

    public function scopeRetornaAtivos(Builder $query): Builder
    {
        return $query
            ->where('ativo', true);
    }

    protected function precoFormatado(): Attribute
    {
        return Attribute::make(
            get: fn () => 'R$ '.number_format($this->preco_centavos / 100, 2, ',', '.'),
        );
    }

    public function barbearia(): BelongsTo
    {
        return $this->belongsTo(Barbearia::class);
    }
}
