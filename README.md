# Barbearia App (JAPA_BARBEARIA)

Projeto de estudo em andamento: um sistema de agendamento para barbearias, com várias barbearias na mesma
instalação (multi-tenant). O foco é praticar **TDD**, **Vite** e **React**, com a regra de negócio escrita
primeiro em testes.

> **Status:** em desenvolvimento. O progresso das missões fica em [`doc/missoes.md`](doc/missoes.md).

## O que já existe

- **Barbearias** com identificadores UUID e soft delete.
- **Serviços** com preço em centavos, escopo de ativos (`Servico::ativos()`) e accessors.
- **Clientes** identificados pelo celular, com normalização e validação de celular brasileiro
  (`PhoneNormalizer` e a regra `CelularBrasileiro`). Telefone único entre clientes ativos.
- **Horário de funcionamento** por dia da semana, com dias fechados (feriados e férias).
- **Expediente do dia** (`ObterExpediente`) e identificação de cliente (`IdentificarCliente`) como Actions.
- **Bloqueios de agenda** (almoço recorrente, cursos e folgas): em andamento. Os testes já estão escritos; a
  Action `ObterBloqueio` ainda não foi implementada.

## Stack

- PHP 8.3 e Laravel 13
- Pest 4 para os testes
- Vite 8 e Tailwind CSS 4 no front-end
- React: objeto de estudo do projeto. Ainda não é usado no código da aplicação (`resources/js/app.js` está vazio).
- SQLite por padrão; MySQL é opcional (variáveis `DB_*` no `.env`).

## Como rodar

Requisitos: PHP 8.3, Composer e Node.js.

```bash
composer setup    # instala dependências, cria o .env, gera a chave, migra o banco e compila o front-end
composer dev      # servidor, fila e Vite em paralelo
```

Os valores sensíveis ficam só no `.env`, que não vai para o repositório. Use `.env.example` como modelo.

## Testes

```bash
composer test     # ou: php artisan test
```

Estado atual: 65 testes, 56 passam e 9 falham. As falhas são do módulo de bloqueios (`ObterBloqueioTest`), que
corresponde à missão 1.3 ainda em andamento.

A ideia do projeto é seguir o ciclo TDD: escrever o teste que descreve a regra, vê-lo falhar, implementar o
mínimo para passar e refatorar.

## Estrutura

```
app/
  Actions/        casos de uso (Agenda/ObterExpediente, Clientes/IdentificarCliente)
  Models/         Barbearia, Cliente, Servico, HorarioFuncionamento, DiaFechado, User
  Rules/          CelularBrasileiro
  Support/        PhoneNormalizer
database/
  migrations/     esquema das tabelas
  factories/      dados de teste
tests/
  Unit/           regras puras
  Feature/        regras de negócio com banco (Actions, models e regras)
doc/
  missoes.md      missões, perguntas e revisões do estudo (também em missoes.html, para ler formatado)
resources/        front-end (Blade, CSS e JavaScript)
```

## Estudo

O arquivo [`doc/missoes.md`](doc/missoes.md) é o caderno de trabalho do projeto. Ele reúne as missões, as
perguntas abertas e as revisões de código, com a sequência de decisões de cada missão.
