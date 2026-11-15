<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class DiaFechado extends Model
{
    /** @use HasFactory<\Database\Factories\DiaFechadoFactory> */
    use HasFactory;

    protected $table = 'dias_fechado';

    protected $fillable = [
        'barbearia_id', 
        'data_inicio', 
        'data_fim', 
        'motivo'
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date'
    ];



    public function barbearia()
    {
        return $this->belongsTo(Barbearia::class);
    }
}
