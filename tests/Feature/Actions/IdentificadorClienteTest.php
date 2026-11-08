<?php

use App\Models\Cliente;
use Laravel\Mcp\Client;

it('teste da Action IdentificarCliente', function () {

})->with([
    'cria um cliente novo quando o telefone não existe na barbearia' => ['12945678901', 'Cliente existente'],

    'reutiliza o cliente existente quando o telefone já existe' => ['12999999999', 'Novo cliente'],

    'Encontra o cliente mesmo com o telefone digitado em outro formato' => ['(12) 94567-8901', 'Novo cliente'],

    'Não reutiliza um cliente de outra barbearia com o mesmo telefone' => ['12945678901', 'Novo cliente'],

    'Não reutiliza um cliente excluído: cria um novo' => [Cliente::factory()->create()->telefone, 'Novo cliente'],
    ],);