# Barbearia App: Missões e Code Reviews

Este arquivo é o nosso caderno de trabalho. As missões, os reviews e as perguntas ficam aqui. O chat fica só para avisos curtos e dúvidas rápidas.

## Como usar

- **Para responder**, escreva dentro do bloco `resposta` que fica logo abaixo de cada pergunta. Ele começa com três crases e a palavra `resposta`, e termina com três crases. Escreva entre essas duas linhas.
- **Para marcar uma tarefa como feita**, troque `- [ ]` por `- [x]`.
- **Quando terminar**, avise no chat com "respondi" ou "pronto para review". Eu leio este arquivo e escrevo a revisão logo abaixo da sua resposta, num bloco que começa com **Revisão**.
- **Para ler com formatação**, abra `http://localhost:8080/barbearia/barbearia_japa/doc/missoes.html` com o Apache do XAMPP ligado. A página lê este arquivo. Depois de salvar uma resposta, aperte F5.

Exemplo de resposta:

````
```resposta
Escolhi X porque Y.
```
````

## Progresso

| Missão | Tema | Status |
| --- | --- | --- |
| 0.1 | PhoneNormalizer + Rule CelularBrasileiro | Aprovada |
| 0.2 | Barbearia e Cliente (UUID, multi-tenant, soft delete) | Aprovada |
| 0.3 | Telefone único entre ativos + Action IdentificarCliente | Aprovada |
| 1.1 | Serviços (preço em centavos, escopos, accessors) | Em revisão |
| 1.2 | Horário de funcionamento: dias úteis, feriados, férias (RF017) | Não iniciada |
| 1.3 | Bloqueios de agenda: almoço, cursos, folgas (RF018) | Não iniciada |
| 1.4 | Agendamentos: status, snapshot de preço e duração, sem sobreposição (RN001) | Não iniciada |
| 1.5 | Cálculo de disponibilidade (RF006, RN003, RN004) | Não iniciada |
| 1.6 | Unificação de clientes (RF013) | Não iniciada |

## Perguntas em aberto

Responda todas antes do próximo review. As perguntas que você já respondeu no chat estão registradas aqui, com a minha revisão e uma pergunta de continuação quando faltou algo.

### P1. Inativo ou excluído?

Um serviço inativo não aparece no portal. Então o model `Servico` também precisa de soft delete? Pense nos agendamentos antigos que vão apontar para ele, e na diferença entre "parei de oferecer" e "cadastrei errado".

```resposta
O serviço é inativo. Nesse caso acredito que não precise do soft delete pois eu eu posso usar um mutator para trazer somente 'ativos'. Os serviços que parei de oferecer, seja por atualização no serviço em si ou em algum campo no tempo, preço... podem ser inativados e a referência a eles na tabela agendamento sempre estará lá. Quanto aos registros feitos incorretamente eu poderia deletar, mas se alguém já agendou fica complicado. Contudo também não posso permitir que o meu cliente saia prejudicado em uma situação hipotética em que ele registra um preço ridículo de baixo e alguém agenda. Talvez eu deva criar os registros por padrão inativos e pedir conferência posterior para ativá-los.
```

> **Revisão (14/11):** a decisão está certa, mas falta o porquê. Responda a P1.1.

#### P1.1. Por que o `Servico` não precisa de soft delete?

Considere os dois casos. **"Parei de oferecer"**: `ativo = false`, o serviço sai do portal e os agendamentos antigos continuam apontando para ele. **"Cadastrei errado"**: se ninguém agendou, o serviço pode ser apagado de verdade. E se alguém agendou, o que impede a exclusão? Dica: lembre o que você usou na chave estrangeira entre clientes e barbearias. Responda em 2 ou 3 linhas.

```resposta
Na resposta anterior eu já respondo isso. Mas o que usei entre Cliente e Barbearia foi o restrinctDelete que impede que um registro pai seja deletado se contiver filho. Eu posso fazer um softDele que não é pego no restrinct mas se eu for seguir com o soft delete eu tiraria o campo ativo e refaria a lógica nesse sentido. 
```

### P2. O preço mudou

O barbeiro sobe o corte de R$ 40 para R$ 50. Os agendamentos já marcados para a semana que vem devem cobrar qual valor? Isso afeta esta tabela ou a de agendamentos (Missão 1.4)?

```resposta
Os agendamentos já marcados devem ser cobrados com o preço do momento do agendamento.
```

> **Revisão (14/11):** correto. Isso se chama *snapshot*: a tabela `agendamentos` vai ter a própria coluna `preco_centavos`, copiada do serviço na hora de agendar. Mudar o preço não afeta a tabela `servicos`, e sim a de agendamentos, na Missão 1.4.

#### P2.1. E se a duração mudar?

O barbeiro muda o corte de 30 para 45 minutos. Um corte já marcado para amanhã, das 10h às 10h30, passa a ocupar até as 10h45? Pense no horário das 10h30, que pode já ter outro cliente. O que isso diz sobre o snapshot da duração?

```resposta
    O horário do serviço no momento do agendamento também, tal como o preço, será copiado para a tabela de agendamento. Dessa forma, valerá o que o cliente agendou. Por outro lado, é preciso por uma regra nessas mudanças porque não pode se sobrepor ao horário de outro cliente. Posteriormente deve ter regra para estabelecer um intervalo seguro de agendamento dado que podem haver flutações no tempo a depender de atrasos, tamanho do cabelo e outros fatores que fogem ao controle.
```

### P3. Verificação de entendimento da Missão 0.3

#### P3.1. O escopo invisível

Por que `$barbearia->clientes()->where(...)` não encontra clientes excluídos, se em nenhum lugar está escrito `deleted_at`?

```resposta
    Eu não preciso passar o campo deleted_at pois uso o trait SoftDelete. A expressão não retorna clientes deletados pois não passou o método withTrashed que inclui os registros "apagados".
```

#### P3.2. O teste mais forte

No teste 4 da `IdentificarCliente`, por que verificar `$cliente->barbearia->is($barbearia)` é mais forte que só verificar `Cliente::count()`?

```resposta
    Por que o objeto pode trazer todos os clientes registrados independente da barbearia. Se eu preciso verificar se tal cliente pertence a somente a barbearia x, a primeira expressão é mais forte. Se tiver outro motivo me explique.
```

#### P3.3. Desafio opcional: `createOrFirst()`

Duas pessoas com o mesmo telefone agendam no mesmo segundo. Por que o `createOrFirst()` resolve essa condição de corrida e o `firstOrCreate()` não resolve? Deixe em branco se não quiser encarar agora.

```resposta
    Basicamente por prioridade do que executar por vez. O createOrFirst faz a inserção imediatamente, se houver uma constraint que proiba chave duplicada ele não irá permitir.
```

### P4. `number_format()` ou `Number::currency()`?

```resposta
Não há motivo específico, foi sugerido no autocomplete. Queria garantir que o usuário visse sempre um formato único, com duas casas depois da vírgula e ponto na casa do milhar.
```

> **Revisão (14/11):** obrigado pela honestidade. Usar o autocomplete não tem problema. O problema é colocar no projeto código que você não sabe explicar. Você acertou sem saber: o `Number::currency()` depende da extensão `intl`, que costuma vir desativada no XAMPP. Além disso, ele coloca um **espaço inseparável** (U+00A0) depois de "R$", e isso quebraria o seu teste 6. A tela mostraria o mesmo texto, mas o `toBe('R$ 40,00')` falharia.

#### P4.1. A extensão `intl` está ativa no seu PHP?

Rode `php -m` no terminal e procure `intl` na lista. Cole aqui o que encontrou.

```resposta
kleiton@DESKTOP-OTNR744 MINGW64 /c/xampp/htdocs/barbearia/barbearia_japa (main)
$ php -m
[PHP Modules]
bcmath
calendar
Core
ctype
curl
date
dom
fileinfo
filter
gd
hash
iconv
intl
json
libxml
mbstring
mysqlnd
openssl
pcre
PDO
pdo_mysql
pdo_sqlite
Phar
random
readline
Reflection
session
SimpleXML
soap
SPL
standard
tokenizer
xml
xmlreader
xmlwriter
zip
zlib

[Zend Modules]
```

## Missão 1.1: Serviços

O catálogo de serviços da barbearia (RF007): nome, descrição, duração, preço e status. A duração é a peça que o RN002 e o RN003 vão usar para montar a agenda.

### Teoria

- **Dinheiro nunca é float.** `0.1 + 0.2 == 0.3` dá `false`. Guardamos o valor como inteiro em centavos (R$ 45,50 vira 4550). A formatação só acontece na hora de exibir.
- **Escopos locais** dão nome a uma condição de consulta que se repete, e se combinam com relacionamentos: `$barbearia->servicos()->ativos()`. Existe também a forma moderna com o atributo `#[Scope]`.
- **Valor padrão no banco vs. no model.** O `->default(true)` da migration não aparece no objeto logo depois do `create()`. A propriedade `$attributes` do model resolve isso.

### Modelagem: tabela `servicos`

| Coluna | Tipo | Observação |
| --- | --- | --- |
| `id` | auto-increment | |
| `barbearia_id` | chave estrangeira | `restrictOnDelete()` |
| `nome` | string | |
| `descricao` | text, nullable | |
| `duracao_minutos` | inteiro sem sinal | |
| `preco_centavos` | inteiro sem sinal | |
| `ativo` | boolean, padrão `true` | |
| timestamps | | |

### Testes pedidos (`tests/Feature/ServicoTest.php`)

| # | Comportamento |
| --- | --- |
| 1 | Um serviço pertence a uma barbearia, e a barbearia tem vários serviços |
| 2 | Um serviço novo nasce ativo, verificado no objeto retornado pelo `create()` |
| 3 | O escopo `ativos` retorna só os serviços ativos |
| 4 | `$barbearia->servicos()->ativos()` não retorna serviços de outra barbearia |
| 5 | `duracao_minutos` e `preco_centavos` voltam como inteiros (casts) |
| 6 | `preco_formatado`: 4000 → `R$ 40,00`; 4550 → `R$ 45,50`; 100000 → `R$ 1.000,00`; 5 → `R$ 0,05` |

## Review da Missão 1.1 (14/11)

Os 9 testes passam, mas a missão ainda não está aprovada. O código de produção não está no Git, e três testes passariam mesmo sem o código que deveriam provar.

### O que ficou bom

- O `$attributes` com `'ativo' => true` resolveu a Teoria 3, e o teste 2 prova isso.
- `restrictOnDelete()` na chave estrangeira.
- Accessor só com `get`, sem depender da extensão `intl`.
- Você corrigiu o teste 6 original, que era uma **tautologia**: `expect($precoFormatado)->toBe($precoFormatado)` compara a variável com ela mesma e nunca falha. Um teste que não pode falhar não prova nada.

### Bloqueante 1: o commit `feat:` não tem a implementação

O commit `50b4fd8 feat: cria Serviço...` só alterou `tests/Feature/ServicoTest.php`. O model, a migration, a factory e a alteração em `Barbearia` continuam fora do Git. Rode `git status` **antes** de cada commit. Não reescreva o histórico: depois dos ajustes, faça um commit `feat:` com os 4 arquivos. O commit `error:` também não segue o padrão. Os tipos que usamos são `test:`, `feat:`, `fix:` e `refactor:`.

### Bloqueante 2: testes que passam pelo motivo errado

Faça cada experimento, veja o teste continuar verde e só depois corrija o teste.

| Teste | Experimento | Por que continua verde | Ajuste |
| --- | --- | --- | --- |
| 5. Casts | Apague o array `$casts` | O objeto em memória guarda o `int` gerado pela factory, e o cast nem é usado | Crie com strings, `['preco_centavos' => '4550', 'duracao_minutos' => '30']`, e verifique `toBe(4550)` e `toBe(30)` |
| 4. Isolamento | Tire o `->retornaAtivos()` | A barbearia 1 não tem nenhum serviço inativo, então o escopo não filtra nada | Adicione um serviço inativo na barbearia 1 |
| 1. Relacionamentos | Apague o método `servicos()` de `Barbearia` | O teste só verifica o `belongsTo` | Verifique `$barbearia->servicos` com `toHaveCount(2)` |

Antes de confiar num teste verde, quebre o código que ele protege e veja se ele fica vermelho.

### Bloqueante 3: `descricao` fora do `$fillable`

As factories ignoram o `$fillable`, por isso os testes passam. Quando o painel fizer `$barbearia->servicos()->create($dados)`, a descrição vai ser descartada sem nenhum erro. Escreva um teste que crie o serviço **sem a factory** e verifique que a descrição foi gravada. Veja-o falhar e depois corrija.

### Ajustes

| Onde | Problema | Ajuste |
| --- | --- | --- |
| Migration | `integer()` aceita negativo | `unsignedInteger()` |
| `ServicoFactory` | `randomNumber()` pode gerar 0 minutos, o que quebraria a disponibilidade na Missão 1.5 | `randomElement([15, 30, 45, 60])` e `numberBetween(2000, 15000)` |
| `ServicoFactory` | `name()` gera nome de pessoa como nome de serviço | `randomElement(['Corte', 'Barba', 'Corte + Barba', ...])` |
| Escopo | Em `retornaAtivos`, a palavra "retorna" não acrescenta nada | Renomeie para `ativos`. Pesquise o `#[Scope]` e escolha uma forma |
| Nomes dos testes | Começam com maiúscula, e o 2 descreve a técnica em vez do comportamento | `it('nasce ativo quando o status não é informado')` |
| Teste 3 | `expect(Servico::retornaAtivos())->count()` esconde a intenção | `expect(Servico::ativos()->count())->toBe(3)` |
| Formatação | Espaços irregulares | Rode `vendor/bin/pint` antes de cada commit |

### Para pensar (sem ação agora)

- O accessor divide `preco_centavos / 100`, uma conta de float. Aqui é aceitável porque acontece só na exibição. Cálculo sempre em centavos inteiros, float no máximo na última linha antes da tela.
- `barbearia_id` no `$fillable`: a barbearia vem do contexto, nunca do formulário.

### Ordem de trabalho

- [ ] Responder as perguntas em aberto deste documento
- [ ] Fazer os 3 experimentos do Bloqueante 2
- [ ] Ajustar os testes 1, 4 e 5 e adicionar o teste da `descricao`, confirmando que o teste novo fica vermelho. Commit `test: fortalece testes de Servico`
- [ ] Corrigir `$fillable`, migration, factory e o nome do escopo até tudo ficar verde. Rodar `vendor/bin/pint` e conferir com `git status`. Commit `feat: implementa model, migration e factory de Servico`
- [ ] `php artisan migrate:fresh` no MySQL e um `Servico::factory()->create()` no Tinker para conferir o `preco_formatado`
- [ ] Avisar no chat: "pronto para review"

## Histórico da Fase 0

A Fase 0 foi concluída em 08/11. O registro completo dos reviews está no documento do Claude Docs. Aqui ficam as decisões e as lições que continuam valendo.

### Decisões registradas

| Tema | Decisão | Motivo |
| --- | --- | --- |
| Identificador do cliente | UUID v7 como chave primária `id` (`HasUuids`) | O v7 é temporal, então a inserção é sequencial no índice clusterizado do InnoDB |
| Chave estrangeira | `restrictOnDelete()` | Apagar dados é sempre uma decisão explícita no código, nunca efeito colateral |
| Desativar cadastro | Soft delete em Barbearia e Cliente | Mantém o histórico para relatórios (RF014, RN008) |
| Telefone único entre ativos | Opção B: coluna gerada `telefone_ativo` com `storedAs` | O banco garante a regra, e o dado fica preservado para o restore |
| LGPD | Anonimização como processo próprio, na Fase 6 | Soft delete não é exclusão. A coluna `telefone` vai precisar aceitar nulo |
| Restore | Permitido só com o telefone livre. Com conflito, o caminho é a unificação | Criar um cadastro novo divide o histórico do cliente |
| `IdentificarCliente` | Ignora os excluídos e mantém o nome cadastrado | Só um administrador desfaz uma exclusão |

### Lições que se repetem

1. **Um teste precisa falhar pelo motivo certo.** Use a exceção específica (`UniqueConstraintViolationException`, e não `QueryException`).
2. **Leia do banco, não da memória.** O `fresh()` relê o registro gravado.
3. **Teste o retorno, não só o efeito colateral.** Contar linhas não prova que o objeto certo foi devolvido.
4. **Quebre o código para testar o teste.** Se o teste continua verde, ele não protege nada.
5. **As factories ignoram o `$fillable`.** O mass assignment precisa de um teste próprio, sem factory.
6. **Os dados da factory precisam ser válidos e realistas.**
7. **Commits no padrão `tipo: descrição`.** O `refactor:` não muda comportamento, e o `git status` vem antes de todo commit.
8. **Migrations que já foram para produção nunca são editadas.** A mudança vira uma migration nova.
