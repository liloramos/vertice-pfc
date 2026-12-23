# Testes do backend — Vértice

**Projeto:** Vértice
**Etapa:** PFC I
**Responsável pela execução:** Murilo César Ramos Melo

## 1. Objetivo

Após a implementação inicial do backend, realizamos os testes das principais funcionalidades do CRM para verificar o funcionamento das operações comerciais, das regras de negócio e do isolamento das informações entre empresas.

Como o frontend permanece na etapa de prototipação, utilizamos o Postman para realizar as requisições diretamente à API do sistema.

## 2. Ambiente utilizado

- Windows.
- PHP 8.4.13.
- Laravel.
- PostgreSQL.
- Postman.
- PHPUnit 13.5.5.
- Banco de dados local com informações fictícias.

## 3. Testes funcionais manuais

Realizamos seis casos de teste, contemplando 21 verificações individuais.

| Código | Funcionalidade | Resultado observado | Situação |

| CT-BE-01 | Autenticação | O sistema permitiu o login válido, identificou o usuário, rejeitou credenciais incorretas e invalidou o token após o logout. | Aprovado |
| CT-BE-02 | Isolamento multiempresa | As consultas retornaram os clientes das respectivas empresas e impediram o acesso individual a um cliente de outra empresa. | Aprovado |
| CT-BE-03 | Gerenciamento de clientes | Cadastramos, atualizamos e consultamos um cliente, mantendo seu vínculo com a empresa. | Aprovado |
| CT-BE-04 | Cadastro de oportunidades | Consultamos as etapas do funil, cadastramos uma oportunidade e recuperamos suas informações. | Aprovado |
| CT-BE-05 | Movimentação e encerramento | Movimentamos uma oportunidade, registramos seu histórico, encerramos a negociação como ganha e verificamos o bloqueio de novas movimentações. | Aprovado |
| CT-BE-06 | Importação CSV | Importamos dois contatos e verificamos que o sistema rejeitou uma nova importação dos mesmos registros. | Aprovado |

## 4. Resultados das requisições

| Caso de teste | Operação | HTTP esperado | HTTP recebido |

| CT-BE-01 | Login válido | 200 | 200 |
| CT-BE-01 | Identificação do usuário | 200 | 200 |
| CT-BE-01 | Login inválido | 401 | 401 |
| CT-BE-01 | Logout | 204 | 204 |
| CT-BE-01 | Reutilização do token revogado | 401 | 401 |
| CT-BE-02 | Consulta dos clientes da Alfa | 200 | 200 |
| CT-BE-02 | Consulta dos clientes da Beta | 200 | 200 |
| CT-BE-02 | Consulta de cliente de outra empresa | 404 | 404 |
| CT-BE-03 | Cadastro de cliente | 201 | 201 |
| CT-BE-03 | Atualização de cliente | 200 | 200 |
| CT-BE-03 | Consulta do cliente atualizado | 200 | 200 |
| CT-BE-04 | Consulta das etapas do funil | 200 | 200 |
| CT-BE-04 | Cadastro de oportunidade | 201 | 201 |
| CT-BE-04 | Consulta da oportunidade | 200 | 200 |
| CT-BE-05 | Movimentação de oportunidade | 200 | 200 |
| CT-BE-05 | Encerramento da negociação | 200 | 200 |
| CT-BE-05 | Consulta do histórico | 200 | 200 |
| CT-BE-05 | Movimentação após encerramento | 409 | 409 |
| CT-BE-06 | Prévia da importação | 201 | 201 |
| CT-BE-06 | Confirmação da importação | 200 | 200 |
| CT-BE-06 | Importação duplicada | 422 | 422 |

## 5. Testes do serviço de importação

Utilizamos o PHPUnit para verificar o comportamento do serviço CustomerCsv sem realizar requisições HTTP ou operações no banco de dados.

| Código | Teste | Resultado |

| TU-01 | Normalização de nome e e-mail | Aprovado |
| TU-02 | Rejeição de cabeçalho incorreto | Aprovado |
| TU-03 | Rejeição de registro sem nome | Aprovado |
| TU-04 | Rejeição de e-mails duplicados | Aprovado |

A execução apresentou quatro testes aprovados e cinco asserções, com tempo total de 249 ms e utilização de 46 MB de memória.

Para reproduzir a execução, utilizamos o seguinte comando dentro da pasta backend:

```powershell
.\vendor\bin\phpunit.bat --bootstrap vendor/autoload.php tests/Unit/CustomerCsvTest.php
```

## 6. Limitações

Os testes foram direcionados às funcionalidades implementadas durante o PFC I. Não avaliamos todos os cenários possíveis de utilização, operações concorrentes, desempenho sob carga ou todas as combinações de permissões.

O encerramento de oportunidades por perda e as funcionalidades ainda não implementadas serão contemplados nas próximas etapas de validação.

Os testes do serviço CSV utilizaram o componente de validação do Laravel, sem dependência de operações no PostgreSQL.

## 7. Evidências e arquivos relacionados

- [Evidências dos testes](evidencias/)
- [Arquivo CSV utilizado](dados/clientes-teste.csv)
- [Código dos testes do serviço CSV](../backend/tests/Unit/CustomerCsvTest.php)
- [Documentação da API](../backend/api.md)
- [Testes dos protótipos](resultados-testes.md)
