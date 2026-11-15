<?php

namespace App\Actions\Agenda;

use App\Models\Barbearia;
use App\Models\DiaFechado;
use App\Models\HorarioFuncionamento;
use Carbon\CarbonInterface;


class ObterExpediente {
    public static function handle(Barbearia $barbearia, CarbonInterface $data): ?HorarioFuncionamento{

       $estaFechado = $barbearia->diasFechados()->whereDate('data_inicio', '<=', $data)->whereDate('data_fim', '>=', $data)->first();

       if ($estaFechado) {
           return null;
       }

       $diaDaSemana = $data->dayOfWeekIso;

       $horarioFuncionamento = $barbearia->horariosFuncionamento()->where('dia_semana', $diaDaSemana)->first();

       if (!$horarioFuncionamento) {
           return null;
       }

       return $horarioFuncionamento;
       
    }
}