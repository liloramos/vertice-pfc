# Declaração de uso de inteligência artificial — Vértice

**Instituição:** UniEVANGÉLICA

**Curso:** Engenharia de Software

**Projeto:** Vértice — CRM multiempresa com inteligência artificial

**Etapa:** PFC I — adequação após a apresentação à banca

**Data:** 23/12/2026

**Integrantes:** Murilo César Ramos Melo, Marcelo Alencar Quessada, Otávio Lião e Vitor José Rodrigues de Aquino.

## 1. Finalidade da utilização

Durante o desenvolvimento do Vértice, utilizamos ferramentas de inteligência artificial como apoio à elaboração e revisão da documentação, à compreensão de conceitos técnicos e à implementação inicial do sistema. Registramos essa utilização em atenção ao Art. 33 do regulamento do PFC.

Os materiais encaminhados pelos integrantes, as discussões do grupo, as decisões de escopo, os relatos coletados na pesquisa e as atividades executadas serviram de base para a organização da documentação. Na revisão dos textos, utilizamos o ChatGPT para corrigir problemas de ortografia, acentuação, pontuação, concordância e gramática, melhorar a coesão e a clareza da redação e manter um padrão entre os arquivos produzidos em diferentes momentos do projeto.

Além da revisão linguística, utilizamos a ferramenta para sugerir estruturas de documentos, elaborar minutas a partir das informações fornecidas pelo grupo, organizar tabelas, relacionar informações entre os artefatos e identificar inconsistências. Os textos e as sugestões foram conferidos por nós antes da entrega, preservando o significado das informações e a responsabilidade acadêmica da equipe.

Na implementação, usamos também o Codex como assistente de desenvolvimento. Essa utilização é registrada separadamente da revisão textual, pois envolveu adaptação de código, modelagem e verificações técnicas.

## 2. Ferramentas utilizadas

| Ferramenta | Finalidade |

| ChatGPT (OpenAI) | Revisão da língua portuguesa, coesão e padronização dos textos, organização documental, elaboração de minutas, análise dos relatos da pesquisa, apoio à modelagem e aos diagramas, explicação de conceitos técnicos, preparação de requisições e testes. |
| Codex (OpenAI) | Análise dos artefatos existentes, estruturação do backend, adaptação de código, revisão da modelagem de dados, verificações técnicas e ajustes na documentação. |

O Figma, o Postman, o PHPUnit, o GitHub e o Trello foram utilizados, respectivamente, para prototipação, execução de requisições, testes automatizados, versionamento e acompanhamento das atividades. Os testes no Postman foram executados manualmente, sem geração automática de coleções ou testes pelo recurso de IA da ferramenta.

## 3. Utilização na documentação e nos artefatos acadêmicos

| Arquivos ou materiais | Assistência prestada |

| [Escopo e registro de alinhamento](escopo/) | Organização das decisões do grupo, elaboração e revisão da redação, delimitação do produto e separação das funcionalidades do PFC I e do PFC II. |
| [Documentação de requisitos](requisitos/) | Apoio à organização e revisão dos materiais encaminhados pelo integrante responsável, identificação de lacunas entre escopo e requisitos e padronização do README. As versões originais em DOCX foram preservadas. |
| [Pesquisa com potenciais usuários](pesquisa/) | Organização das transcrições fornecidas, síntese e análise qualitativa das respostas, associação das necessidades identificadas aos requisitos e preparação dos textos de apresentação dos resultados. Os relatos são provenientes das entrevistas realizadas pelo grupo. |
| [Pesquisa de soluções existentes](pesquisa/solucoes-existentes.md) e [comparativo](pesquisa/comparativo-crm-v0.1.pdf) | Apoio à estruturação do quadro comparativo, organização das informações sobre as plataformas pesquisadas e revisão textual. |
| [Prototipação](prototipos/) | Apoio à análise de coerência das interfaces com os requisitos, identificação de fluxos a complementar e organização do histórico das versões. Os protótipos foram produzidos pelo integrante responsável no Figma. |
| [Modelagem de dados e fluxos](modelagem/) | Apoio à revisão dos fluxos, geração de propostas de diagramas editáveis do DER, organização das entidades, atributos e relacionamentos e documentação das decisões. Os fluxogramas e o caso de uso encaminhados pelo integrante responsável foram preservados. |
| [Arquitetura e decisões tecnológicas](arquitetura/) | Apoio à comparação das alternativas tecnológicas, estruturação da proposta de arquitetura, elaboração do diagrama e redação das justificativas técnicas. |
| [Análise de reaproveitamento](reaproveitamento/) | Apoio à leitura do código anterior, identificação de componentes compatíveis com o novo escopo e documentação das dependências e adaptações. |
| [Planejamento e resultados dos protótipos](../tests/planejamento-testes.md) e [registro das revisões](../tests/resultados-testes.md) | Organização e revisão dos roteiros e registros encaminhados pela equipe, correção da redação e padronização das tabelas. |
| [Registro de testes do backend](../tests/testes-backend.md) | Apoio à definição dos cenários, organização das respostas efetivamente obtidas, elaboração de minuta do relatório e padronização dos registros. |
| Esta declaração | Organização das informações sobre o uso de IA a partir das atividades realizadas e dos registros existentes no projeto. |

A assistência na redação não substitui as fontes originais dos materiais nem a conferência de seu conteúdo. A equipe foi responsável por verificar as informações, as referências e a coerência dos documentos com o sistema.

## 4. Pesquisa com potenciais usuários

A pesquisa foi realizada com três representantes de estabelecimentos de diferentes segmentos comerciais. Foram recebidas quatro mensagens de áudio pelo WhatsApp, com autorização dos participantes para utilização acadêmica dos relatos, conforme o registro de evidências.

Utilizamos o ChatGPT para auxiliar na organização das transcrições fornecidas, na síntese das respostas e na identificação dos pontos relacionados à proposta do Vértice. As entrevistas e as respostas não foram produzidas pela inteligência artificial. Os áudios originais permanecem sob responsabilidade da equipe e as transcrições publicadas não identificam diretamente os participantes.

Os resultados representam um levantamento inicial de necessidades e percepções sobre a proposta do sistema, e não uma validação de uso do software em funcionamento.

## 5. Assistência à implementação inicial

Na adequação após a banca, utilizamos o Codex para auxiliar na implementação de uma aplicação independente do sistema anterior, seguindo o escopo revisado, os requisitos e as decisões técnicas do Vértice.

A assistência envolveu a criação e adaptação dos seguintes componentes:

- Estrutura Laravel, configurações, dependências e instruções de execução do backend.
- Modelos Eloquent, enums, migrations, relacionamentos, restrições de integridade, factories e seeder com dados fictícios.
- Autenticação com Laravel Sanctum, controle de acesso por empresa e perfil, controllers, middlewares, validações e rotas da API.
- Cadastro e consulta de clientes, cadastro de oportunidades, movimentação e encerramento de negociações e histórico das etapas.
- Serviço de leitura de CSV, identificação de duplicidades, prévia e confirmação de importação de contatos.
- Verificações de sintaxe, dependências, migrations, inicialização da aplicação e registros técnicos de desenvolvimento.

Os trechos de código reaproveitados do sistema anterior foram identificados no registro de reaproveitamento. O novo backend não utiliza o banco de produção nem as funcionalidades operacionais do restaurante.

As decisões de escopo e os critérios de implementação foram definidos e aprovados pelo responsável pela atividade. O Codex gerou e adaptou componentes de software a partir das instruções fornecidas. A conferência, a publicação no repositório e a validação funcional local ficaram sob responsabilidade de Murilo César Ramos Melo.

O detalhamento dos arquivos modificados, das decisões sugeridas e das verificações executadas encontra-se em [Registro de assistência do Codex — PFC I](assistencia-codex-pfc-i.md).

## 6. Assistência aos testes

Os testes dos protótipos foram planejados e executados pelo integrante responsável no Figma, conforme os registros da equipe. A inteligência artificial auxiliou na organização e revisão dos documentos relacionados a essa atividade.

Na validação do backend, o ChatGPT auxiliou na escolha dos cenários, na preparação das requisições HTTP, na explicação dos resultados esperados e na identificação de problemas de configuração durante a execução. Murilo configurou o ambiente local, cadastrou as credenciais fictícias, montou as requisições no Postman, executou as operações manualmente, conferiu as respostas e coletou as capturas de tela.

Foram executados seis casos funcionais, com 21 verificações planejadas, abrangendo autenticação, isolamento de leitura entre empresas, gerenciamento de clientes, cadastro de oportunidades, movimentação e encerramento por ganho e importação CSV.

Também utilizamos o ChatGPT para elaborar o roteiro dos quatro testes do serviço `CustomerCsv` para nortear a codificação, posteriormente inserido no projeto e executado localmente por Murilo com o PHPUnit. Os quatro testes passaram, totalizando cinco asserções. Essa suíte utiliza o componente de validação do Laravel, sem requisições HTTP ou operações no PostgreSQL.

Os resultados foram obtidos por meio da execução real dos testes e estão registrados nos seguintes arquivos:

- [Testes do backend](../tests/testes-backend.md).
- [Evidências das execuções](../tests/evidencias/).
- [Dados fictícios utilizados na importação](../tests/dados/clientes-teste.csv).
- [Código dos testes do serviço CSV](../backend/tests/Unit/CustomerCsvTest.php).

Os resultados se limitam aos cenários levantados. A suíte extensa de testes com assistência de IA do sistema anterior não foi reaproveitada como evidência de validação do novo Vértice. Os resultados da implementação atual não demonstram a correção das falhas históricas daquele sistema.

## 7. Responsabilidade e transparência

As ferramentas de IA foram utilizadas como recursos de apoio, e não como substitutas da responsabilidade acadêmica dos integrantes. A equipe mantém a responsabilidade pela definição do problema, pelas decisões do projeto, pelos materiais originais fornecidos, pelas atividades realizadas e pela conferência dos artefatos entregues.

Utilizamos a inteligência artificial como ferramenta de apoio durante o desenvolvimento do projeto, principalmente na correção ortográfica e gramatical, na organização das informações, na melhoria da coesão dos textos e na padronização dos documentos produzidos pela equipe. Também utilizamos essas ferramentas como auxílio na elaboração de diagramas, na implementação do sistema e na preparação dos testes. As decisões do projeto, a revisão dos materiais e a validação dos resultados ficaram sob responsabilidade dos integrantes.

O uso dessas ferramentas durante o desenvolvimento também não significa que o módulo de inteligência artificial do Vértice esteja implementado. Nesta etapa, esse módulo permanece na especificação, prototipação, modelagem e definição arquitetural, com implementação prevista para o PFC II.

## 8. Registros complementares

- [Repositório do projeto](https://github.com/liloramos/vertice-pfc).
- [Registro de assistência do Codex](assistencia-codex-pfc-i.md).
- [Quadro de acompanhamento das atividades](https://trello.com/b/gOw39Xyy/).
- [Commit da implementação inicial](https://github.com/liloramos/vertice-pfc/commit/b58ff0e448e6b0ce23d049af12ed3b32ea943fe1).
- [Commit dos testes e evidências](https://github.com/liloramos/vertice-pfc/commit/203a3d27acb34c2414e7594a8c374d13de224809).
