# Vértice

Projeto Final de Curso de Engenharia de Software - UniEVANGÉLICA.

## Sobre o projeto

O Vértice é um sistema de CRM multiempresa com inteligência artificial, voltado para a gestão de clientes e o acompanhamento de oportunidades comerciais.

Nosso objetivo é centralizar as informações comerciais das empresas, permitir a importação de dados de outros sistemas e utilizar a inteligência artificial para auxiliar os gestores na análise dessas informações e na tomada de decisões.

## Equipe

- **Murilo César Ramos Melo:** coordenação, escopo, arquitetura, modelagem, desenvolvimento e testes do backend.
- **Marcelo Alencar Quessada:** pesquisa com usuários, análise de soluções existentes, fluxogramas, caso de uso e apoio à modelagem.
- **Otávio Lião:** prototipação das interfaces e testes dos protótipos.
- **Vitor José Rodrigues de Aquino:** requisitos, regras de negócio, rastreabilidade e segurança.

**Orientador:** Prof. Luiz Carlos Barbosa Martins.

## PFC I

Nesta etapa, definimos o escopo, os requisitos, os protótipos, a arquitetura e a estrutura do banco de dados. Também implementamos as funcionalidades iniciais do backend:

- Autenticação e controle de acesso.
- Isolamento dos dados entre empresas.
- Cadastro, consulta e atualização de clientes.
- Cadastro e acompanhamento de oportunidades.
- Movimentação e histórico das etapas do funil.
- Encerramento de oportunidades.
- Importação básica de contatos por CSV.

## Tecnologias

- PHP
- Laravel
- PostgreSQL
- Laravel Sanctum
- API REST

Utilizamos o Figma para os protótipos, o Draw.io para os diagramas, o Postman e o PHPUnit para os testes, o GitHub para versionamento e o Trello para organização das atividades.

## Documentação

- [Escopo do projeto](docs/escopo/)
- [Pesquisa com usuários e soluções existentes](docs/pesquisa/)
- [Requisitos e regras de negócio](docs/requisitos/)
- [Protótipos](docs/prototipos/)
- [Modelagem, fluxogramas e caso de uso](docs/modelagem/)
- [Arquitetura e decisões tecnológicas](docs/arquitetura/)
- [Análise de reaproveitamento](docs/reaproveitamento/)
- [Histórico do desenvolvimento](docs/relatorios/historico-desenvolvimento.md)
- [Cronograma](docs/relatorios/cronograma.md)
- [Registro de acompanhamento](docs/versoes-diarias/)
- [Documento de especificação do PFC I](docs/especificacao/Vertice_Especificacao_PFC_I_Revisada.pdf)
- [Documento de especificação editável](docs/especificacao/Vertice_Especificacao_PFC_I_Revisada.docx)

## Testes

| Categoria | Executados | Aprovados |

| Testes dos protótipos | 5 | 5 |
| Testes funcionais do backend | 6 | 6 |
| Testes do serviço CSV | 4 | 4 |
| Total | 15 | 15 |

Realizamos 21 verificações nos seis casos de testes funcionais do backend. Todos os testes foram executados utilizando dados fictícios e os resultados correspondem aos cenários avaliados nesta etapa.

- [Testes dos protótipos](tests/resultados-testes.md)
- [Testes do backend](tests/testes-backend.md)
- [Evidências](tests/evidencias/)

## Execução

- [Configuração e execução do backend](backend/README.md)
- [Documentação da API](backend/api.md)

## PFC II

Para a próxima etapa, planejamos desenvolver o frontend em React e TypeScript, ampliar os recursos do CRM e da importação de dados, implementar o dashboard e integrar a inteligência artificial para geração de insights comerciais. Também ampliaremos os testes e realizaremos a validação com usuários.

## Acompanhamento

Organizamos as atividades e responsabilidades da equipe pelo [Trello](https://trello.com/b/gOw39Xyy/).

## Uso de inteligência artificial

Utilizamos o ChatGPT e o Codex como ferramentas de apoio à correção e organização dos textos, à modelagem, ao desenvolvimento e à preparação dos testes.

- [Declaração de uso de inteligência artificial](docs/uso-de-ia.md)
- [Registro de assistência do Codex](docs/assistencia-codex-pfc-i.md)