<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Barbearia extends Model
{
    /** @use HasFactory<\Database\Factories\BarbeariaFactory> */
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
}
