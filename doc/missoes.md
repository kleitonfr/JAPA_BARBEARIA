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
| 1.1 | Serviços (preço em centavos, escopos, accessors) | Aprovada |
| 1.2 | Horário de funcionamento: dias úteis, feriados, férias (RF017) | 2 bloqueantes |
| 1.3 | Bloqueios de agenda: almoço, cursos, folgas (RF018) | Liberada |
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

> **Revisão 2 (14/11): aprovada, com duas correções.**
>
> 1. **Mutator não filtra consulta.** O mutator transforma um valor quando você o **atribui**, como no telefone. O que traz só os serviços ativos é o **escopo** que você criou nesta missão. O nome certo importa: se você disser "mutator" para outro dev, ele vai procurar no lugar errado.
> 2. **O "preço ridículo de baixo"** é uma boa preocupação. Mas fazer o serviço nascer inativo muda o teste 2, que é um requisito. Mudar requisito é decisão do dono da barbearia, não do dev sozinho. Guarde a ideia ("revisar antes de ativar") para quando construirmos o painel. E lembre que o snapshot já resolve metade do problema: quem agendou fica com o preço daquele momento, e a barbearia decide se honra ou cancela.

#### P1.1. Por que o `Servico` não precisa de soft delete?

Considere os dois casos. **"Parei de oferecer"**: `ativo = false`, o serviço sai do portal e os agendamentos antigos continuam apontando para ele. **"Cadastrei errado"**: se ninguém agendou, o serviço pode ser apagado de verdade. E se alguém agendou, o que impede a exclusão? Dica: lembre o que você usou na chave estrangeira entre clientes e barbearias. Responda em 2 ou 3 linhas.

```resposta
Na resposta anterior eu já respondo isso. Mas o que usei entre Cliente e Barbearia foi o restrinctDelete que impede que um registro pai seja deletado se contiver filho. Eu posso fazer um softDele que não é pego no restrinct mas se eu for seguir com o soft delete eu tiraria o campo ativo e refaria a lógica nesse sentido. 
```

> **Revisão (14/11): correto, e você percebeu algo importante sobre o soft delete.** O `restrictOnDelete()` impede apagar um serviço que tem agendamentos. E é verdade que o soft delete passa por cima do restrict: ele é um `UPDATE` na coluna `deleted_at`, não um `DELETE`, e a chave estrangeira só reage a `DELETE`.
>
> Uma correção: soft delete e `ativo` não são intercambiáveis. Eles respondem perguntas diferentes. O `ativo` responde "o serviço aparece no portal?", e o barbeiro liga e desliga quando quiser. O soft delete responde "o serviço ainda existe no painel?". A decisão para o `Servico` fica assim: só o `ativo`, mais a exclusão de verdade, que o banco bloqueia quando já existem agendamentos.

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

> **Revisão (14/11): correto.** Com o snapshot, mudar a duração no serviço não altera nenhum agendamento existente. Então a mudança em si nunca cria sobreposição: a duração nova só vale para os próximos agendamentos. A regra de "não sobrepor" é verificada no momento de **agendar** (RN001, Missão 1.4). O intervalo de segurança entre atendimentos é uma ótima ideia de produto. No mercado ele se chama *buffer*, ou tempo de folga, e vamos considerá-lo no cálculo de disponibilidade da Missão 1.5.

### P3. Verificação de entendimento da Missão 0.3

#### P3.1. O escopo invisível

Por que `$barbearia->clientes()->where(...)` não encontra clientes excluídos, se em nenhum lugar está escrito `deleted_at`?

```resposta
    Eu não preciso passar o campo deleted_at pois uso o trait SoftDelete. A expressão não retorna clientes deletados pois não passou o método withTrashed que inclui os registros "apagados".
```

> **Revisão (14/11): certo no "o quê", falta o "como".** "Porque uso o trait" diz o que acontece, não como acontece. O trait `SoftDeletes` registra um **escopo global** no model. Ele é parecido com o escopo local que você criou nesta missão, com uma diferença: é aplicado **automaticamente em toda consulta** do model, inclusive nas que passam por um relacionamento, como `$barbearia->clientes()`. O `withTrashed()` tira esse escopo da consulta. Responda a P3.1.1.

#### P3.1.1. Opcional: encontre o escopo global no código do Laravel

Abra `vendor/laravel/framework/src/Illuminate/Database/Eloquent/SoftDeletes.php` e o `SoftDeletingScope.php`, que fica na mesma pasta. Responda: (a) qual método do trait registra o escopo? (b) qual linha do `SoftDeletingScope` adiciona a condição de `deleted_at` à consulta? Saber ler o código do framework é uma habilidade que separa o júnior do pleno.

```resposta

```

#### P3.2. O teste mais forte

No teste 4 da `IdentificarCliente`, por que verificar `$cliente->barbearia->is($barbearia)` é mais forte que só verificar `Cliente::count()`?

```resposta
    Por que o objeto pode trazer todos os clientes registrados independente da barbearia. Se eu preciso verificar se tal cliente pertence a somente a barbearia x, a primeira expressão é mais forte. Se tiver outro motivo me explique.
```

> **Revisão (14/11): certo. Você pediu o outro motivo, e ele é este.** O `Cliente::count()` verifica o **efeito colateral**: quantas linhas existem. O `is($barbearia)` verifica o **retorno**, que é o contrato da Action. Quem vai usar a Action é o agendamento: ele pega o cliente retornado e grava o agendamento nele. Imagine um bug em que a Action cria o cliente certo, mas devolve o da outra barbearia. A contagem continua certa, e o agendamento é gravado no cliente de outra barbearia. É um vazamento de dados entre barbearias, o pior bug que um sistema multi-tenant pode ter. Só a verificação do retorno pega esse bug.

#### P3.3. Desafio opcional: `createOrFirst()`

Duas pessoas com o mesmo telefone agendam no mesmo segundo. Por que o `createOrFirst()` resolve essa condição de corrida e o `firstOrCreate()` não resolve? Deixe em branco se não quiser encarar agora.

```resposta
    Basicamente por prioridade do que executar por vez. O createOrFirst faz a inserção imediatamente, se houver uma constraint que proiba chave duplicada ele não irá permitir.
```

> **Revisão (14/11): a ideia está certa, mas o termo não é "prioridade".** O que resolve é a **ordem das operações** e **quem decide o empate**.
>
> - O `firstOrCreate()` faz um `SELECT` e depois um `INSERT`. Entre os dois, a outra requisição pode inserir. As duas concluem "não encontrei", as duas inserem, e a segunda recebe `UniqueConstraintViolationException`.
> - O `createOrFirst()` faz o `INSERT` primeiro. Se o banco recusar por unicidade, ele captura a exceção e faz o `SELECT`, que agora encontra o registro da outra requisição.
>
> Quem decide o empate é o **índice único do banco**, que é atômico. Sem o índice `(barbearia_id, telefone_ativo)`, o `createOrFirst()` não resolveria nada. Mais um motivo para a regra morar no banco, como você fez na Parte A da 0.3. **Desafio concluído.** Repare que a sua `IdentificarCliente` faz `first()` e depois `create()`, o mesmo padrão do `firstOrCreate()`. A troca fica como refatoração opcional.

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

> **Revisão (14/11): o `intl` está ativo, então eu me enganei sobre o seu ambiente.** No seu PHP, o `Number::currency()` funcionaria. Mesmo assim, o `number_format()` continua sendo a escolha certa. Eu rodei `Number::currency(40, 'BRL', 'pt_BR')` no seu projeto:
>
> ```
> resultado: "R$ 40,00"
> bytes:     52 24 c2a0 34 30 2c 30 30
> igual a "R$ 40,00" do teste? false
> ```
>
> O `c2a0` é o espaço inseparável: na tela parece um espaço comum, mas para o computador é outro caractere, e o teste 6 falharia. Além disso, o servidor de produção pode não ter o `intl`. Agora você sabe defender a escolha: **saída previsível e nenhuma dependência de extensão**. Escreva isso num comentário curto acima do accessor. É o tipo de comentário que vale a pena: explica um porquê que o código não mostra.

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

## Review da Missão 1.1, segunda rodada (14/11)

Falta pouco. Os testes 1, 4 e 5 agora provam o que dizem. O teste 5 com strings ficou exatamente como deveria: sem o cast, ele fica vermelho. A `descricao` entrou no `$fillable`, a migration usa `unsignedInteger()`, os nomes dos testes estão no padrão e o Pint foi rodado. São 45 testes verdes. Ainda ficaram três pendências do review anterior, e a organização dos commits precisa de atenção.

### Bloqueante: a `descricao` foi corrigida sem teste

O `$fillable` está certo, mas nenhum teste prova isso. Faça o experimento: tire `'descricao'` do `$fillable` e rode os testes. Os 45 continuam verdes. Se alguém apagar essa linha daqui a seis meses, nada avisa. Código sem teste é código que ninguém pediu.

Escreva o teste pedido no Bloqueante 3, criando o serviço **sem a factory**: `$barbearia->servicos()->create([...])`. Como a correção já existe, faça o caminho inverso: escreva o teste, tire a `descricao` do `$fillable`, veja o teste **vermelho**, devolva a linha e veja o teste verde.

### Pendências do review anterior

| Onde | Situação | O que fazer |
| --- | --- | --- |
| Escopo | Continua `retornaAtivos` | Renomeie para `ativos`, escolhendo entre `scopeAtivos` e o atributo `#[Scope]`. Ajuste os testes 3 e 4 |
| Teste 3 | Continua `expect(Servico::retornaAtivos())->count()` | `expect(Servico::ativos()->count())->toBe(3)` |
| `ServicoFactory` | `name()` continua gerando nome de pessoa | `randomElement(['Corte', 'Barba', 'Corte + Barba', 'Pigmentação', 'Sobrancelha'])` |
| `ServicoFactory` | `16` minutos (erro de digitação?) e preço a partir de `200` (R$ 2,00) | `15` minutos e `numberBetween(2000, 15000)` |

### Os commits: um commit, três intenções

O commit `a090cae feat: correções aplicadas a servicoTest` tem 15 arquivos e mistura três coisas diferentes:

| O que está no commit | Arquivos | Commit que deveria ser |
| --- | --- | --- |
| Formatação do Pint em arquivos que não têm nada a ver com Serviço | 9 arquivos: `Cliente`, `PhoneNormalizer`, a migration de clientes, `Pest.php` e testes antigos | `style: formata o projeto com pint` |
| Testes de Serviço | `ServicoTest.php` | `test: fortalece testes de Servico` |
| Implementação de Serviço | model, migration, factory e `Barbearia` | `feat: implementa model, migration e factory de Servico` |
| Caderno de missões | `doc/` | `docs: cria caderno de missões` |

A mensagem ainda descreve só os testes. Quem procurar no histórico "quando o model `Servico` foi criado?" não vai encontrar.

Para a próxima vez:

1. **Rode o Pint antes de começar a missão** e faça um commit `style:` só com a formatação. Assim ela não se mistura com o trabalho.
2. **Escolha arquivo por arquivo** o que entra em cada commit, com `git add caminho/do/arquivo`. Confira com `git status` antes de cada `git commit`.

Não reescreva o histórico. Daqui para a frente, um commit por intenção.

### Detalhes

- Teste 4: a variável `$servicoBarbearia1` guarda **três** serviços. O nome deve dizer isso (`$servicosDaBarbearia1`). Mais simples ainda: crie o inativo com `create(['ativo' => false])`, como no teste 3, sem o `update()`.
- O comentário acima do `$attributes` explica **o que** o código faz. Troque por um comentário que explique **por quê**: "o default da migration não chega ao objeto logo depois do `create()`".
- As caixas da primeira ordem de trabalho continuaram desmarcadas. Marcar o que você fez faz parte da entrega.

### Ordem de trabalho para fechar a 1.1

Cada passo é um commit. Repare que o passo 4 é o primeiro `refactor:` de verdade: o comportamento não muda, e os testes ficam verdes antes e depois.

> **Atualização (14/11):** esta lista foi substituída pelo **Fechamento da 1.1**, na seção da Missão 1.2. Os passos 2 a 4 não estão no repositório: não há commit depois do `a090cae`, e o `Servico.php` ainda tem `scopeRetornaAtivos`. O `migrate:fresh` no MySQL rodou sem erro, e isso está aprovado.

Saída do `migrate:fresh` e do Tinker:

```resposta
     php artisan migrate:fresh

  Dropping all tables .......................................... 326.44ms DONE

   INFO  Preparing database.

  Creating migration table ...................................... 43.30ms DONE

   INFO  Running migrations.

  0001_01_01_000000_create_users_table ......................... 149.89ms DONE
  0001_01_01_000001_create_cache_table .......................... 88.27ms DONE
  0001_01_01_000002_create_jobs_table .......................... 245.58ms DONE
  2026_11_08_011358_create_barbearias_table ..................... 38.73ms DONE
  2026_11_08_014435_create_clientes_table ....................... 99.84ms DONE
  2026_11_11_003109_create_servicos_table ....................... 92.78ms DONE

```

## Missão 1.2: Horário de funcionamento

A partir desta missão, o formato muda: menos perguntas, mais construção. O review só aponta o que bloqueia, e a próxima missão sai junto com ele.

### Fechamento da 1.1 (cerca de 15 minutos)

Três commits pequenos, nesta ordem. Rode `git status` antes de cada um.

- [x] **Teste da `descricao`.** No `ServicoTest.php`, crie o serviço sem a factory, com `$barbearia->servicos()->create(['nome' => 'Corte', 'descricao' => 'Tesoura e máquina', 'duracao_minutos' => 30, 'preco_centavos' => 4000])`, e verifique a `descricao` com `fresh()`. Tire `'descricao'` do `$fillable`, veja o teste ficar vermelho e devolva a linha. Commit `test: garante que a descricao é gravada por mass assignment`
- [x] **Factory.** Troque o `name()` por `randomElement(['Corte', 'Barba', 'Corte + Barba', 'Sobrancelha'])`, o `16` por `15` e o `200` por `2000`. Commit `fix: gera dados realistas na ServicoFactory`
- [x] **Escopo.** Renomeie `scopeRetornaAtivos` para `scopeAtivos` e use `Servico::ativos()->count()` nos testes 3 e 4. Os testes ficam verdes antes e depois. Commit `refactor: renomeia escopo para ativos`

### O que vamos construir

A Missão 1.5 vai calcular os horários livres, e ela vai precisar de uma resposta para uma pergunta simples: **"nesta data, a barbearia abre? De que horas a que horas?"** Esta missão constrói essa resposta. Ela tem três partes:

1. **Horário semanal**: segunda das 9h às 19h, sábado das 8h às 14h, e assim por diante. Um dia sem horário cadastrado é um dia fechado.
2. **Fechamentos**: feriados (um dia) e férias (vários dias), com data de início e fim, as duas inclusivas.
3. **Action `ObterExpediente`**: recebe a barbearia e uma data e devolve o horário daquele dia, ou `null` se a barbearia estiver fechada.

Pausas dentro do dia, como o almoço, ficam para a Missão 1.3 (bloqueios).

### Teoria rápida

- **Dia da semana no Carbon.** `$data->dayOfWeek` vai de `0` (domingo) a `6` (sábado). Existe também o `dayOfWeekIso`, que vai de `1` (segunda) a `7` (domingo). Use o `dayOfWeek` e não misture os dois.
- **Coluna `time`.** Guarda só a hora (`09:00:00`) e volta do banco como string. Strings no formato `H:i:s` podem ser comparadas diretamente: `'09:00:00' < '19:00:00'`. Isso vai ser útil na 1.5.
- **"A data está dentro do período?"** É uma consulta com duas condições: `whereDate('data_inicio', '<=', $data)->whereDate('data_fim', '>=', $data)`.
- **`beforeEach` do Pest.** Todos os testes da Action precisam da mesma barbearia com o mesmo horário semanal. O `beforeEach(function () { $this->barbearia = ...; })` monta isso uma vez para cada teste, e os testes usam `$this->barbearia`.

### Modelagem

Tabela `horarios_funcionamento` (model `HorarioFuncionamento`):

| Coluna | Tipo | Observação |
| --- | --- | --- |
| `id` | auto-increment | |
| `barbearia_id` | chave estrangeira | `restrictOnDelete()` |
| `dia_semana` | `unsignedTinyInteger` | 0 = domingo, 6 = sábado |
| `abre_as` | `time` | |
| `fecha_as` | `time` | |
| timestamps | | |
| único | `(barbearia_id, dia_semana)` | um horário por dia da semana |

Tabela `fechamentos` (model `Fechamento`):

| Coluna | Tipo | Observação |
| --- | --- | --- |
| `id` | auto-increment | |
| `barbearia_id` | chave estrangeira | `restrictOnDelete()` |
| `data_inicio` | `date` | cast `'date'` no model |
| `data_fim` | `date` | igual ao início quando é um feriado de um dia |
| `motivo` | string, nullable | "Natal", "Férias coletivas" |
| timestamps | | |

Não esqueça os relacionamentos `horariosFuncionamento()` e `fechamentos()` em `Barbearia`, nem as factories dos dois models.

### Testes

O calendário dos testes, com datas reais:

| Data | Dia | Situação |
| --- | --- | --- |
| 15/11/2026 | domingo | Sem horário cadastrado |
| 16/11/2026 | segunda | Dia normal |
| 20/11/2026 | sexta | Feriado (Consciência Negra) |
| 28/12/2026 a 08/01/2027 | segunda a sexta | Férias, atravessando a virada do ano |
| 11/01/2027 | segunda | Primeiro dia depois das férias |

No `beforeEach`, crie uma barbearia com horário de segunda a sexta, das 09:00 às 19:00.

`tests/Feature/HorarioFuncionamentoTest.php`:

| # | Comportamento |
| --- | --- |
| 1 | Não permite dois horários no mesmo dia da semana para a mesma barbearia (`UniqueConstraintViolationException`) |
| 2 | Permite o mesmo dia da semana em barbearias diferentes |

`tests/Feature/Actions/ObterExpedienteTest.php`:

| # | Comportamento |
| --- | --- |
| 3 | Na segunda, 16/11, devolve o horário das 09:00 às 19:00 |
| 4 | No domingo, 15/11, devolve `null` |
| 5 | No feriado de 20/11, devolve `null` |
| 6 | Durante as férias, devolve `null`, com um dataset de três datas: o primeiro dia (28/12), um dia do ano seguinte (05/01/2027) e o último dia (08/01/2027) |
| 7 | Em 11/01/2027, logo depois das férias, devolve o horário normal |
| 8 | Um fechamento de **outra** barbearia em 16/11 não fecha esta |

Assinatura: `app/Actions/Agenda/ObterExpediente.php`, com o método `handle(Barbearia $barbearia, CarbonInterface $data): ?HorarioFuncionamento`.

### A única pergunta desta missão

O teste 6 usa os dois extremos das férias, o primeiro e o último dia. Que bug ele pega que um teste só com o dia do meio não pegaria? Responda numa linha.

```resposta
    garantir que está dentro de um intervalo inclusivo de um determinado período testando os casos de borda que é o primeiro e ultimo dia de férias. É a garantia de que realmente conta a partir da data defininida em DiaFechado.

```

> **Revisão (15/11): correto.** O bug que esse teste pega é usar `<` em vez de `<=` (ou `>` em vez de `>=`). Com o dia do meio, esse erro passaria despercebido.

## Review da Missão 1.2 (15/11)

**A Missão 1.1 está aprovada.** O fechamento chegou em commits separados. Um detalhe: o commit `refactor:` mudou só os testes, e a renomeação do escopo no model foi parar no `feat:` da 1.2. Entre esses dois commits, os testes ficaram vermelhos. Num `refactor:`, o código e os testes mudam juntos.

**Sobre a 1.2:** a estrutura está boa. As tabelas, o índice único, o `restrictOnDelete()`, o `beforeEach`, o `sequence()` e o dataset das férias estão certos. Suas duas decisões também estão aprovadas. O `dayOfWeekIso` foi aplicado de forma consistente: na migration, na factory e na Action. E `DiaFechado` é um nome que você escolheu e usou em todo lugar. São 56 testes verdes, mas há dois bloqueantes.

### Bloqueante 1: os testes 5 e 6 passam sem a regra das férias

O `beforeEach` cria horário **só para a segunda-feira** (`dia_semana = 1`). Agora confira o dia da semana das datas testadas:

| Data | Dia | Por que devolve `null` hoje |
| --- | --- | --- |
| 20/11/2026 | sexta | Não existe horário na sexta |
| 05/01/2027 | terça | Não existe horário na terça |
| 08/01/2027 | sexta | Não existe horário na sexta |
| 28/12/2026 | segunda | Esta é a única data que prova as férias |

Faça o experimento: apague a verificação de `diasFechados` da Action. O teste 5 e duas das três datas do teste 6 continuam verdes. É a lição de sempre: um `null` precisa ter **um único motivo possível**.

**Correção:** no `beforeEach`, crie o horário de **segunda a sexta** (dias 1 a 5), com um `sequence()` ou um `foreach`. Depois, refaça o experimento: todas as datas têm de ficar vermelhas.

### Bloqueante 2: a Action devolve texto, não dados

A Missão 1.5 vai perguntar à Action "a que horas abre?" e "a que horas fecha?" para montar os horários livres. Hoje ela recebe `'09:00 - 19:00'` e teria de quebrar esse texto de volta em dados. É a mesma lição do `preco_formatado`: a **formatação acontece só na exibição**. O dado circula cru.

**Correção:**
- A assinatura passa a ser `handle(Barbearia $barbearia, CarbonInterface $data): ?HorarioFuncionamento`, com o tipo de retorno declarado.
- A Action devolve `$horarioFuncionamento`, não `->horario`.
- Os testes verificam `->abre_as` igual a `'09:00:00'` e `->fecha_as` igual a `'19:00:00'`.
- O accessor `horario` pode continuar no model, para uso na tela.

### Ajustes

| Onde | Problema | Ajuste |
| --- | --- | --- |
| `ObterExpediente` | `static` e o namespace `App\Actions` fogem do padrão da `IdentificarCliente` | Método de instância, `(new ObterExpediente)->handle(...)`, em `App\Actions\Agenda` |
| `HorarioFuncionamentoFactory` | `dia_semana` aleatório: duas chamadas da factory na mesma barbearia vão colidir no índice único **às vezes**. Um teste que falha às vezes é pior que um teste que sempre falha | Fixe o padrão em `1` e deixe cada teste escolher o dia. Fixe também o `fecha_as` em `'19:00:00'` e remova o `while` |

### Ordem de trabalho

- [x] Corrigir o `beforeEach` para segunda a sexta e trocar as verificações para `abre_as` e `fecha_as`. Fazer o experimento. Commit `test: corrige expediente para segunda a sexta e verifica o horario retornado`
- [x] A Action devolve `?HorarioFuncionamento`. Commit `fix: ObterExpediente devolve o horario em vez de texto`
- [x] Mover a Action para `App\Actions\Agenda` e torná-la de instância, junto com os testes, no **mesmo** commit. Commit `refactor: padroniza ObterExpediente com as outras Actions`
- [ ] Factory sem colisão. Commit `fix: HorarioFuncionamentoFactory sem colisao de dia`
- [ ] Depois disso, seguir para a Missão 1.3

### Ordem de trabalho

- [X] Fechamento da 1.1 (3 commits acima)
- [X] `vendor/bin/pint` e, se ele mudar algo, um commit `style:` antes de começar
- [x] Testes 1 a 8 vermelhos. Commit `test: adiciona testes de horario de funcionamento e expediente`
- [x] Migrations, models, factories, relacionamentos e Action até tudo ficar verde. Commit `feat: cria horario de funcionamento, fechamentos e ObterExpediente`
- [x] `php artisan migrate:fresh` no MySQL
- [x] Avisar no chat: "pronto para review"

## Missão 1.3: Bloqueios de agenda

Comece só depois de concluir a ordem de trabalho do review da 1.2.

### O que vamos construir

Na 1.2 você respondeu "a barbearia abre neste dia?". Agora a pergunta é **"dentro do expediente, quais faixas de horário estão bloqueadas?"** (RF018). Existem dois tipos de bloqueio:

- **Recorrentes**: repetem toda semana no mesmo dia e horário. Exemplo: o almoço de segunda a sexta, das 12h às 13h.
- **Pontuais**: acontecem numa data e hora específicas. Exemplos: um curso na segunda, das 15h às 17h, ou uma folga de vários dias.

A Action `ObterBloqueios` junta os dois tipos e devolve, para uma data, a lista de faixas bloqueadas daquele dia. A Missão 1.5 vai usar essa lista junto com o expediente.

### Teoria rápida

- **Intervalo semiaberto `[inicio, fim)`.** O início pertence ao intervalo, e o fim não. Assim, um corte das 10:00 às 10:30 e outro das 10:30 às 11:00 **não** se sobrepõem, e a meia-noite pertence a um dia só. Todo intervalo deste sistema segue essa convenção daqui para a frente.
- **Value object.** É uma classe pequena e imutável que representa um valor do domínio, não uma tabela. Crie `app/Support/Intervalo.php`:

  ```php
  final readonly class Intervalo
  {
      public function __construct(
          public CarbonImmutable $inicio,
          public CarbonImmutable $fim,
      ) {}
  }
  ```

  Por que `CarbonImmutable`? Com o `Carbon` comum, `$inicio->addMinutes(30)` **altera** o próprio objeto, e o intervalo de outra pessoa muda junto. O `CarbonImmutable` devolve um objeto novo e nunca altera o original.
- **Recortar ao dia.** Um bloqueio pontual que começa na segunda às 14h e termina na quarta às 12h ocupa, na terça, o dia inteiro: de terça 00:00 até quarta 00:00. Para recortar, use o maior entre os dois inícios e o menor entre os dois fins: `$a->max($b)` e `$a->min($b)`.

### Modelagem

| Tabela | Colunas |
| --- | --- |
| `bloqueios_recorrentes` | `barbearia_id` (`restrictOnDelete()`), `dia_semana` (ISO, de 1 a 7, como na 1.2), `inicio` (`time`), `fim` (`time`), `motivo` (nullable), timestamps |
| `bloqueios` | `barbearia_id` (`restrictOnDelete()`), `inicio` (`dateTime`), `fim` (`dateTime`), `motivo` (nullable), timestamps |

Crie os models, as factories com valores fixos e realistas, e os relacionamentos em `Barbearia`.

### Testes

`tests/Feature/Actions/ObterBloqueiosTest.php`. Assinatura: `app/Actions/Agenda/ObterBloqueios.php`, com o método `handle(Barbearia $barbearia, CarbonInterface $data): Collection`. A coleção contém objetos `Intervalo`, ordenados pelo início.

| # | Comportamento |
| --- | --- |
| 1 | O almoço recorrente de segunda (12:00 às 13:00) aparece na segunda, 16/11, como 16/11 12:00 até 16/11 13:00 |
| 2 | O almoço de segunda não aparece na terça, 17/11 |
| 3 | O bloqueio pontual de 16/11, das 15:00 às 17:00, aparece em 16/11 e não aparece em 17/11 |
| 4 | Um curso de 16/11 14:00 até 18/11 12:00 é recortado ao dia. Use um dataset: em 16/11, das 14:00 até 17/11 00:00; em 17/11, de 00:00 até 18/11 00:00; em 18/11, de 00:00 até 12:00 |
| 5 | Um bloqueio que **termina** exatamente em 17/11 00:00 não aparece em 17/11 (o fim não pertence ao intervalo) |
| 6 | Bloqueios recorrentes e pontuais no mesmo dia voltam juntos, ordenados pelo início |
| 7 | Os bloqueios de outra barbearia não aparecem |

Dica para os testes: compare as datas com `->toDateTimeString()`, por exemplo `expect($intervalo->inicio->toDateTimeString())->toBe('2026-11-16 12:00:00')`. Isso evita comparar objetos inteiros.

### A única pergunta desta missão

Com intervalos semiabertos, escreva a condição que diz se os intervalos A e B se sobrepõem, usando só `A.inicio`, `A.fim`, `B.inicio` e `B.fim`. Ela vai ser o coração da Missão 1.4.

```resposta

```

### Ordem de trabalho

- [ ] Testes 1 a 7 vermelhos. Commit `test: adiciona testes de bloqueios de agenda`
- [ ] `Intervalo`, migrations, models, factories, relacionamentos e Action até tudo ficar verde. Commit `feat: cria bloqueios recorrentes e pontuais e ObterBloqueios`
- [ ] `php artisan migrate:fresh` no MySQL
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
