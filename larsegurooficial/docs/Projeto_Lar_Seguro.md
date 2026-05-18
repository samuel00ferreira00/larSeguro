# Projeto Lar Seguro

## Visao Geral

O `Lar Seguro` e uma aplicacao web em PHP com arquitetura simples de MVC, pensada para gerir utentes, funcionarios, sensores, alertas e integracao com um ESP32. O projeto foi organizado para funcionar em XAMPP e inclui:

- frontend em `views/`
- logica de negocio em `controllers/`
- acesso a dados em `models/`
- layouts reutilizaveis em `layuts/`
- configuracoes em `config/`
- rotas nomeadas em `routes/`
- integracao IoT em `api/`, `scripts/` e `arduino/`

## Estrutura Das Pastas

- `index.php`: landing page institucional.
- `views/`: paginas do sistema, login, dashboards, listas, detalhe e edicao.
- `controllers/`: autenticacao, CRUD administrativo e acoes de alertas.
- `models/`: camada de acesso a dados com `BaseModel` e modelos por tabela.
- `layuts/`: cabecalhos, navegacao, rodape e mensagens flash reutilizaveis.
- `config/`: base de dados, autenticacao, timezone, IoT e helpers de vista.
- `routes/`: rotas nomeadas e helpers `route()`, `asset()` e `e()`.
- `api/`: endpoint de rececao de eventos do ESP32.
- `scripts/`: seeds, simuladores e tarefas de manutencao.
- `arduino/`: sketch do ESP32 e ficheiros de apoio ao circuito.
- `public/`: CSS e imagens.
- `logs/`: logs operacionais, incluindo o log do endpoint IoT.

## Arquitetura Aplicacional

### Rotas

As rotas estao centralizadas em `routes/web.php`. Em vez de espalhar caminhos pelos ficheiros, as paginas usam `route('nome.da.rota')`. Isso deixa a navegacao mais consistente e reduz erros em links e formulários.

### Autenticacao

O bootstrap de autenticacao esta em `config/auth.php`. A sessao e iniciada automaticamente por `layuts/page_start.php`, que tambem aplica:

- acesso apenas a convidados, quando necessario
- acesso autenticado
- verificacao basica de perfil
- mensagens flash

### Models

O `models/BaseModel.php` fornece os metodos base:

- `findAll()`
- `findById()`
- `create()`
- `update()`
- `delete()`

Os restantes models acrescentam consultas especificas, como:

- `Utilizador::findByEmail()`
- `Utente::findDetailedById()`
- `Alerta::listRecentWithUtente()`
- `Sensor::createDefaultSetForUtente()`
- `TempoComodoUtente::upsertForUtente()`

### Controllers

Os controladores tratam os fluxos HTTP. Os principais sao:

- `AuthController`: login
- `LogoutController`: logout
- `FuncionarioController`: criar, editar e remover funcionarios
- `UtenteController`: criar, editar, remover, suspender e reativar monitorizacao
- `AlertaController`: marcar alertas como resolvidos

## Fluxos Principais

### Login

O login valida o utilizador por e-mail e senha. Se a senha foi gravada com `password_hash()`, o sistema usa `password_verify()`. Se o perfil for `utente`, o destino e o painel do utente; caso contrario, o destino e o dashboard administrativo.

### Registo De Utente

O registo cria, numa unica operacao:

1. utilizador
2. utente
3. tempos por divisao
4. sensores padrao

Isto e feito dentro de transacao para evitar dados incompletos.

### CRUD Administrativo

O projeto ficou com o CRUD principal funcional:

- criar utentes e funcionarios
- listar utentes e funcionarios
- detalhar utente
- editar utente e funcionario
- remover utente e funcionario
- suspender ou reativar monitorizacao do utente

## Dashboards E Dados Reais

As vistas principais passaram a usar dados reais da base de dados:

- `views/dashboard.php`
- `views/painel_utente.php`
- `views/lista_utentes.php`
- `views/lista_funcionarios.php`
- `views/alertas.php`

Quando a base esta vazia, as paginas mostram estados vazios de forma segura. Quando existem registos, os cards, tabelas e graficos passam a refletir os dados reais.

## Integracao IoT

### Sketch Do ESP32

O sketch esta em `arduino/larSeguro.ino` e agora faz:

- ligacao Wi-Fi
- envio HTTP `POST`
- autenticacao por token
- envio de eventos de movimento por divisao
- envio de eventos de porta
- reconexao Wi-Fi basica

### Logica De Entrada E Saida

Os sensores da porta usam dois PIR:

- `sensorInteriorPin`
- `sensorExteriorPin`

A logica ficou:

- `INTERIOR -> EXTERIOR` dentro da janela temporal = saiu
- `EXTERIOR -> INTERIOR` dentro da janela temporal = entrou

Para reduzir falsos positivos, o sketch usa:

- debounce
- timeout da sequencia
- reset de sequencia invalida

### Endpoint IoT

O endpoint `api/sensor_event.php` aceita:

- `event_type = room_motion`
- `event_type = door_event`

No `room_motion`, o backend:

- garante que o sensor existe
- grava a leitura
- atualiza `status_presenca`
- atualiza `ultimo_comodo_movimento`
- atualiza `ultima_atividade`
- regista historico
- resolve alerta de inatividade da mesma divisao, se existir

No `door_event`, o backend:

- atualiza o estado `em_casa` ou `fora_de_casa`
- atualiza a ultima presenca
- regista historico

### Token IoT

O token partilhado fica em `config/iot.php`. O mesmo valor deve existir no sketch do ESP32.

## Scripts De Apoio

### Seed De Teste

`scripts/seed_demo_iot_user.php` cria um utente de teste valido para o fluxo IoT, caso ainda nao exista.

Credenciais demo criadas durante a validacao:

- `email: iot.demo@larseguro.local`
- `senha: Teste1234`
- `id_utente: 1`

### Simulador De Eventos

`scripts/simulate_sensor_event.php` permite simular o ESP32 pela linha de comandos.

Exemplos:

```bash
php scripts/simulate_sensor_event.php --type=room --utente=1 --room=sala --base-url=http://127.0.0.1/larSeguro
```

```bash
php scripts/simulate_sensor_event.php --type=door --utente=1 --door=entrou --base-url=http://127.0.0.1/larSeguro
```

### Alertas De Inatividade

`scripts/check_inactivity_alerts.php` verifica os utentes `em_casa` e gera alertas quando a ultima atividade ultrapassa o tempo maximo configurado para a divisao atual.

Niveis usados:

- `baixo`
- `medio`
- `critico`

## Qualidade E Limpeza

Durante a revisao global foram confirmados estes pontos:

- `php -l` sem erros de sintaxe em todo o projeto
- diagnosticos do editor sem erros novos
- links e formularios principais coerentes com as rotas
- dashboards e listagens ligados a dados reais
- endpoint IoT funcional
- geracao e resolucao automatica de alertas de inatividade funcional

Tambem foram feitos ajustes para deixar o codigo mais legivel:

- centralizacao de rotas e assets
- centralizacao de helpers de vista
- layouts reutilizaveis
- comentarios curtos nas partes menos obvias
- padronizacao de mensagens e nomes de metodos

## Validacoes Feitas

As validacoes mais relevantes realizadas no ambiente local foram:

- login e logout
- CRUD principal de utentes e funcionarios
- rececao de evento `door_event`
- rececao de evento `room_motion`
- criacao automatica de alerta de inatividade
- resolucao automatica do alerta quando o movimento regressa
- logging do endpoint em `logs/iot.log`

## Configuracao Atual Do ESP32

No momento da validacao, foi identificado o IP local:

- `172.20.10.5`

O sketch ficou apontado para:

- `http://172.20.10.5/larSeguro/api/sensor_event.php`

Se a tua rede mudar, deves atualizar `API_URL` no ficheiro `arduino/larSeguro.ino`.

## Recomendacoes Futuras

O projeto ja esta funcional, mas estas evolucoes melhorariam ainda mais a robustez:

- protecao CSRF nos formularios administrativos
- paginação e pesquisa nas listagens
- confirmacoes modais em vez de `confirm()`
- validacao mais forte no endpoint IoT
- fila de eventos offline no ESP32
- tarefa agendada real para `check_inactivity_alerts.php`
- logs com rotacao automatica

## Ficheiros Mais Importantes

- `config/database.php`
- `config/auth.php`
- `routes/web.php`
- `controllers/UtenteController.php`
- `controllers/FuncionarioController.php`
- `api/sensor_event.php`
- `scripts/check_inactivity_alerts.php`
- `scripts/simulate_sensor_event.php`
- `arduino/larSeguro.ino`

## Estado Final

O projeto encontra-se organizado, funcional e com a integracao IoT preparada para uso real em ambiente local com XAMPP e ESP32, desde que:

- o Apache e o MySQL estejam ativos
- o ESP32 esteja na mesma rede do servidor
- o Wi-Fi esteja configurado no sketch
- o `UTENTE_ID` usado pelo dispositivo exista na base de dados
