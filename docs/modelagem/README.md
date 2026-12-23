# Modelagem de Dados — Vértice

**Projeto:** Vértice  
**Etapa:** PFC I  
**Responsável pela modelagem:** Murilo César Ramos Melo e Marcelo Alencar Quessada

## 1. Objetivo

Elaboramos o modelo de dados do Vértice considerando os requisitos do CRM, os processos comerciais e a necessidade de armazenar informações provenientes de outras aplicações.

A modelagem foi direcionada à utilização do PostgreSQL, considerando os relacionamentos entre as entidades, a integridade das informações e o isolamento dos dados entre empresas.

## 2. Diagrama Entidade-Relacionamento

![Diagrama Entidade-Relacionamento 0.2](der-v0.2.png)

Na [versão 0.2 do DER](der-v0.2.drawio), mantivemos as 14 entidades da versão inicial e acrescentamos `opportunity_movements` para registrar o histórico de mudanças de etapa.

## 3. Entidades

| Entidade | Responsabilidade |
| --- | --- |
| companies | Empresas que utilizam o Vértice. |
| users | Usuários, perfis e informações de acesso. |
| customers | Pessoas e empresas cadastradas como clientes. |
| interactions | Histórico de relacionamento com os clientes. |
| conversations | Organização das conversas. |
| messages | Mensagens vinculadas às conversas. |
| activities | Tarefas, compromissos e acompanhamentos comerciais. |
| pipeline_stages | Etapas do funil comercial. |
| opportunities | Informações relacionadas às oportunidades comerciais. |
| opportunity_movements | Histórico das mudanças de etapa, com origem, destino, usuário e data. |
| imports | Identificação e acompanhamento das importações. |
| import_records | Registros processados durante cada importação. |
| automation_rules | Configurações das regras de automação. |
| analyses | Histórico das análises realizadas pela inteligência artificial. |
| insights | Informações e recomendações resultantes das análises. |

## 4. Decisões da modelagem

### Gestão de empresas e usuários

Separamos as empresas que utilizam o sistema dos clientes cadastrados por elas. Dessa forma, cada organização poderá gerenciar suas informações de maneira independente.

Vinculamos cada usuário a uma empresa e a um dos três perfis de acesso. Definimos o e-mail de login como único em toda a aplicação e restringimos a importação aos perfis Administrador e Gerente.

### Gestão de relacionamento

Separamos clientes, interações, conversas, mensagens e atividades para preservar o histórico de relacionamento e permitir o acompanhamento das operações comerciais.

### Funil comercial

Vinculamos cada oportunidade a um cliente, a um responsável e à etapa atual do funil da empresa.

Para cada movimentação, registramos a etapa anterior, a nova etapa, o usuário e a data. A API grava esse histórico e atualiza a etapa na mesma transação. Mantivemos o valor estimado separado do valor efetivo da venda. O encerramento exige a data e o resultado, além do valor de fechamento em caso de ganho ou do motivo em caso de perda.

### Importação de dados

Optamos pela separação entre importações e registros importados para manter o histórico dos arquivos recebidos, o mapeamento dos campos e os resultados do processamento de cada registro.

Essa estrutura permitirá identificar inconsistências, possíveis duplicidades e a origem das informações armazenadas.

### Inteligência artificial

Separamos as análises dos insights gerados, considerando que uma mesma análise poderá produzir diferentes recomendações. Na versão 0.2, incluímos em `analyses` os campos `period_days` e `data_source` para representar o período e a fonte dos dados da análise contextual.

Também incluímos uma entidade para armazenar as regras de automação, permitindo configurar suas condições de acionamento.

Os insights poderão manter informações relacionadas à revisão humana e aos dados utilizados para fundamentar as recomendações.

### Dashboard

Não definimos uma entidade exclusiva para o dashboard, pois os indicadores serão calculados a partir das informações armazenadas nas entidades comerciais.

## 5. Isolamento das informações

![Isolamento multiempresa 0.2](der-v0.2-isolamento.png)

Incluímos `company_id` nas chaves estrangeiras compostas para restringir os vínculos à mesma empresa. Na API, a empresa do usuário autenticado delimita as consultas e as alterações.

Para os contatos, definimos um índice em `(company_id, email)` sem restrição de unicidade. A importação verifica os e-mails na prévia e na confirmação. Se um cadastro ocorrer ao mesmo tempo que a importação, ambos poderão gravar o mesmo e-mail na empresa.

## 6. Fluxogramas e caso de uso

**Responsável:** Marcelo Alencar Quessada

Elaboramos quatro fluxogramas para representar os principais processos do Vértice, contemplando o gerenciamento de contatos, oportunidades comerciais, atendimento aos clientes e automações com inteligência artificial.

Também documentamos o caso de uso de cadastro de oportunidade comercial, representando as etapas necessárias para registrar uma negociação no sistema.

- [Fluxogramas e caso de uso](fluxogramas-caso-de-uso-v0.1.pdf)

### Diagrama geral de casos de uso

Complementamos a modelagem com um diagrama geral de casos de uso,
relacionando os perfis de usuários às funcionalidades e aos
requisitos do Vértice.

![Diagrama geral de casos de uso](casos-de-uso-v0.1.png)

- [Diagrama editável](casos-de-uso-v0.1.drawio)

## 7. Histórico de versões

| Versão | Data | Descrição |
| --- | --- | --- |
| 0.1 | 22/12/2026 | Modelagem lógica inicial das entidades, atributos, relacionamentos e restrições de integridade. |
| 0.2 | 23/12/2026 | Histórico de movimentações, valor de fechamento, motivo de perda, período e fonte das análises. |

A modelagem representa a estrutura proposta para o banco de dados, podendo sofrer ajustes conforme a revisão dos requisitos e a implementação do sistema.

## 8. Arquivos e referências

- Versão 0.2 — [editável](der-v0.2.drawio), [diagrama lógico](der-v0.2.png) e [isolamento](der-v0.2-isolamento.png)
- Versão 0.1 — [editável](der-v0.1.drawio), [diagrama lógico](der-v0.1.png) e [isolamento](der-v0.1-isolamento.png)
- [Definição do escopo](../escopo/escopo.md)
- [Decisões tecnológicas](../arquitetura/decisoes-tecnologicas.md)
- [Atividade de modelagem no Trello](https://trello.com/c/a358z49h)
