<?php

namespace App\Models;

use Database\Factories\BarbeariaFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Barbearia extends Model
{
    /** @use HasFactory<BarbeariaFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'nome',
        'slug',
    ];

    protected function slug(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => Str::slug($value),
        );
    }

    public function clientes(): HasMany
    {
        return $this->hasMany(Cliente::class);
    }

    public function servicos(): HasMany
    {
        return $this->hasMany(Servico::class);
    }

    public function horariosFuncionamento(): HasMany
    {
        return $this->hasMany(HorarioFuncionamento::class);
    }

    public function diasFechados(): HasMany
    {
        return $this->hasMany(DiaFechado::class);
    }
}
