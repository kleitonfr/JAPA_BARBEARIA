<?php

namespace App\Actions\Clientes;

use App\Models\Barbearia;
use App\Models\Cliente;
use App\Support\PhoneNormalizer;

class IdentificarCliente
{
    /**
     * Encontra o cliente ativo da barbearia pelo telefone ou cria um novo.
     *
     * Clientes excluídos são ignorados de propósito: desfazer uma exclusão
     * é uma ação do administrador, não do portal público.
     */
    public function handle(Barbearia $barbearia, string $nome, string $telefone): Cliente
    {
        $telefoneNormalizado = PhoneNormalizer::normalize($telefone);

        $cliente = $barbearia->clientes()
            ->where('telefone', $telefoneNormalizado)
            ->first();

        if ($cliente) {
            return $cliente;
        }

        return $barbearia->clientes()->create([
            'nome' => $nome,
            'telefone' => $telefoneNormalizado,
        ]);
    }
}
