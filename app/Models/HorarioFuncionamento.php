<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class HorarioFuncionamento extends Model
{
    /** @use HasFactory<\Database\Factories\HorarioFuncionamentoFactory> */
    use HasFactory;

    protected $table = 'horarios_funcionamento';

    protected $fillable = [
        'barbearia_id',
        'dia_semana',
        'abre_as',
        'fecha_as',
    ];

    public function abreAs(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::parse($value)->format('H:i:s'),
        );
    }

    public function fechaAs(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Carbon::parse($value)->format('H:i:s'),
        );
    }

    public function horario(): Attribute
    {
        return Attribute::make(
            get: fn () => Carbon::parse($this->abre_as)->format('H:i') . ' - ' . Carbon::parse($this->fecha_as)->format('H:i'),
        );
    }

    public function barbearia()
    {
        return $this->belongsTo(Barbearia::class);
    }
}
