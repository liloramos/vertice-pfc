# Registro de assistência do Codex — PFC I

**Data:** 23/12/2026
**Escopo:** análise documental, estrutura do backend, modelagem do banco local e implementação inicial da API.

O Codex auxiliou na leitura dos requisitos 0.2, na comparação com o escopo, o DER 0.1, as decisões de arquitetura, a análise de reaproveitamento, o caso de uso, os protótipos e os registros de testes existentes. As seções 1 a 3 registram a primeira etapa. A seção 4 registra o trabalho posterior à aprovação da estrutura inicial.

## 1. Arquivos e componentes

| Arquivos | Assistência prestada |
| --- | --- |
| [der-v0.2.drawio](modelagem/der-v0.2.drawio) e `revisao-der-v0.2.md` | Adaptação das duas páginas do DER 0.1 em arquivo separado. Registro das divergências, da nova entidade de movimentações e das alterações em oportunidades e análises. |
| [reaproveitamento-pfc-i.md](reaproveitamento/reaproveitamento-pfc-i.md) | Identificação da origem e das adaptações dos trechos de `Company`, `User` e `Customer` consultados pelo GitHub. |
| [backend](../backend/) | Seleção de arquivos do esqueleto `laravel/laravel` 13.11.0 para `artisan`, `app/Providers`, `bootstrap`, `config`, `public` e `storage`. Configuração de `.editorconfig`, `.gitignore`, `.env.example`, `composer.json`, `composer.lock`, inicialização da API, conexão PostgreSQL e `routes/api.php`. |
| [app/Models](../backend/app/Models) e [app/Enums](../backend/app/Enums) | Geração e adaptação dos 15 modelos Eloquent, relacionamentos, conversões de atributos e enums de perfil, tipo de contato e situação da oportunidade. |
| [database](../backend/database) | Geração de cinco migrations, três factories e `DatabaseSeeder`. Criação de chaves, índices, restrições e dados fictícios. |
| [backend/README.md](../backend/README.md) e este registro | Instruções de instalação e execução, delimitação da entrega e registro das verificações técnicas. |

Nove linhas em branco foram substituídas por separadores de tabelas nos arquivos abaixo. O conteúdo das células, os roteiros e os resultados registrados pela equipe foram preservados.

- `docs/arquitetura/README.md` e `docs/arquitetura/decisoes-tecnologicas.md`
- `docs/modelagem/README.md`
- `docs/prototipos/README.md`
- `docs/reaproveitamento/analise-reaproveitamento.md`
- `docs/requisitos/README.md`
- `tests/resultados-testes.md`

## 2. Decisões sugeridas

- Manter os três perfis da especificação e restringir o futuro fluxo de importação ao Administrador e ao Gerente.
- Preservar a unicidade global do e-mail de login, incluindo diferenças apenas de maiúsculas e minúsculas.
- Exigir motivo preenchido na perda, valor efetivo no ganho e data nos dois casos. Registrar as mudanças de etapa em tabela própria.
- Armazenar o período e a fonte da análise contextual em colunas com valores delimitados.
- Usar uma instância PostgreSQL local independente, com usuário de aplicação sem privilégios de superusuário. Manter o ambiente privado, os arquivos do servidor e as dependências instaladas fora do Git.

## 3. Verificações técnicas de desenvolvimento

| Verificação | Resultado observado |
| --- | --- |
| Ambiente | PHP 8.4.13, `pdo_pgsql`, Composer 2.10.2 e PostgreSQL 18.4 disponíveis. |
| Dependências | `composer install` instalou 75 pacotes incluindo dependências transitivas. Laravel Framework 13.49.0 e Faker 1.24.1, este apenas em desenvolvimento. `composer validate --strict` e `composer check-platform-reqs` concluídos sem erros. |
| Sintaxe e inicialização | `php -l` em 41 arquivos PHP, incluindo `artisan`. O bootstrap foi conferido novamente após o ajuste do middleware. `php artisan about` identificou o ambiente local. |
| Banco | Conferidos diretório da instância, endereço, porta, usuário e banco. `php artisan migrate` e `migrate:status` indicaram as cinco migrations aplicadas em `vertice_pfc_local`. O catálogo contém 15 tabelas do DER e a tabela de controle do Laravel, 14 chaves estrangeiras simples e 25 compostas. |
| Dados fictícios | Após `php artisan db:seed`, consultas de contagem retornaram 2 empresas, 6 usuários, 4 contatos, 8 etapas e 2 oportunidades. |
| Diagrama | Leitura do XML das duas páginas, conferência dos identificadores e das extremidades dos conectores. Os 137 pares de tabela e coluna coincidiram com o catálogo do PostgreSQL. A disposição visual no editor draw.io ainda precisa de revisão. |
| Rota técnica | `php artisan route:list` mostrou apenas `GET\|HEAD api/health`. A primeira chamada HTTP retornou 500 pela ausência do grupo `api`. Após registrar `withMiddleware()`, uma nova chamada a `GET /api/health` retornou 200 com `{"status":"ok"}`. |
| Repositório | `git diff --check` sem erros. `git check-ignore` confirmou a exclusão do ambiente privado, dos dados PostgreSQL, das dependências e dos logs. |
| Documentação | Os 27 links locais dos quatro novos arquivos Markdown apontaram para arquivos ou diretórios existentes. |

O servidor HTTP temporário e a instância PostgreSQL foram encerrados após as conferências. A estrutura e os dados locais foram mantidos. Nenhum banco do projeto anterior foi utilizado.

As conferências acima são técnicas. A validação funcional, inclusive tentativas de acesso entre empresas, permanece a cargo da equipe. Não foram geradas suítes automatizadas, roteiros finais nem evidências de validação acadêmica.

## 4. Segunda etapa — núcleo da API

Na revisão da base foram aprovados a unicidade global do e-mail, os três perfis, a restrição das importações, o histórico de mudanças de etapa, o motivo obrigatório nas perdas e o valor de fechamento obrigatório nos ganhos.

### Arquivos e assistência prestada

| Arquivos | Alterações |
| --- | --- |
| `docs/escopo/escopo.md`, `docs/modelagem/README.md` e `docs/modelagem/revisao-der-v0.2.md` | Alinhamento dos perfis e das permissões, preservação da definição anterior, registro das decisões e referências às duas versões do DER. As imagens 0.2 já estavam disponíveis no início desta etapa. |
| `docs/pesquisa/README.md` | Correção de dois separadores de tabelas. |
| `backend/composer.json`, `composer.lock`, `config/sanctum.php` e `database/migrations/2026_12_23_000006_create_personal_access_tokens_table.php` | Instalação do Sanctum e adaptação da migration do pacote para tokens de usuários com expiração e datas com fuso horário. |
| `bootstrap/app.php`, `routes/api.php`, `app/Providers/AppServiceProvider.php` | Respostas JSON sem redirecionamento para página de login, rotas, limite de login e permissão de importação. |
| `app/Console/Commands/SetDemoPassword.php`, `app/Http/Middleware/EnsureCrmAccess.php` e `app/Http/Controllers/AuthController.php` | Comando local de senha para as seis contas fictícias, autenticação, consulta da conta, revogação de token e conferência da empresa e do perfil. |
| `app/Models` | Alterações em `User`, `Customer`, `Opportunity`, `OpportunityMovement`, `Import` e `ImportRecord` para autenticação e definição dos campos permitidos na criação e atualização. |
| `app/Http/Requests/CustomerRequest.php`, `StoreOpportunityRequest.php`, `app/Http/Controllers/CustomerController.php` e `OpportunityController.php` | Validação de dados e vínculos por empresa, consultas, cadastro e edição de contatos, cadastro de oportunidades, etapas, histórico e encerramento. Bloqueio da oportunidade dentro da transação de movimentação ou encerramento. |
| `app/Http/Controllers/CustomerImportController.php` e `app/Services/CustomerCsv.php` | Prévia e confirmação do CSV, leitura nativa em PHP, identificação de e-mails repetidos e associação dos contatos aos registros de origem. |
| [backend/README.md](../backend/README.md), [backend/api.md](../backend/api.md) e este registro | Procedimento local para senhas, documentação das rotas e dos parâmetros no Postman e registro da assistência. |

Os caminhos de código são relativos a `backend/`. O Codex sugeriu tokens Bearer de duas horas, paginação de 20 registros e uma prova de conceito com cabeçalho fixo, até 100 contatos e 1 MiB. A confirmação exige o mesmo usuário da prévia. Qualquer pendência bloqueia o lote. A importação completa prevista nos requisitos, inclusive mapeamento e tratamento parcial, permanece para o PFC II.

### Verificações técnicas da segunda etapa

| Verificação | Resultado observado |
| --- | --- |
| Composer | Instalação de `laravel/sanctum` 4.5.0 sem atualização ou remoção dos outros pacotes. `composer validate --strict` e `composer check-platform-reqs` concluídos sem erros. |
| PostgreSQL | Conferidos diretório, host, porta, usuário e nome do banco local. Aplicada somente a migration de tokens. `php artisan migrate:status` exibiu seis migrations aplicadas. A consulta de contagem encontrou as seis contas de demonstração. |
| Laravel e PHP | O Artisan listou 16 rotas e reconheceu `demo:password`. Conferidos os middlewares pelo `route:list -vv`. Os 52 arquivos PHP da aplicação, incluindo `artisan`, passaram por `php -l`. |
| Inicialização HTTP | O servidor temporário local retornou 200 em `GET /api/health` e 401 em `GET /api/me` sem credenciais. |
| Arquivos locais | `git diff --check` sem erros. Confirmado que o ambiente privado, o diretório PostgreSQL, as dependências e os logs estão ignorados pelo Git. |
| Documentação | Conferidos os destinos de 48 links locais e os separadores de tabelas nos sete arquivos Markdown desta etapa. |

O servidor temporário e a instância local iniciada para a migration foram encerrados. Nenhuma senha das contas fictícias foi alterada. Os fluxos autenticados, a segregação entre empresas, as operações comerciais e o processamento de CSV aguardam validação manual. Nenhum resultado foi acrescentado aos testes da equipe.

## 5. Revisão documental após a segunda etapa

O Codex revisou a delimitação entre PFC I e PFC II, a descrição da arquitetura e os textos de [modelagem](modelagem/README.md) e [reaproveitamento](reaproveitamento/reaproveitamento-pfc-i.md). Também corrigiu links e separadores de tabelas e documentou os limites do CSV e o risco de duplicidades em operações concorrentes. A revisão foi restrita à documentação, sem execução de testes funcionais.
