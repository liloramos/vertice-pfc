# Modelagem de Dados — Vértice

**Projeto:** Vértice  
**Etapa:** PFC I  
**Responsável pela modelagem:** Murilo César Ramos Melo e Marcelo Alencar Quessada

## 1. Objetivo

Elaboramos o modelo de dados do Vértice considerando os requisitos do CRM, os processos comerciais e a necessidade de armazenar informações provenientes de outras aplicações.

A modelagem foi direcionada à utilização do PostgreSQL, considerando os relacionamentos entre as entidades, a integridade das informações e o isolamento dos dados entre empresas.

## 2. Diagrama Entidade-Relacionamento

![Diagrama Entidade-Relacionamento](der-v0.1.png)

O modelo inicial possui 14 entidades, organizadas conforme as responsabilidades dos módulos do sistema.

## 3. Entidades

| Entidade | Responsabilidade |

| companies | Empresas que utilizam o Vértice. |
| users | Usuários, perfis e informações de acesso. |
| customers | Pessoas e empresas cadastradas como clientes. |
| interactions | Histórico de relacionamento com os clientes. |
| conversations | Organização das conversas. |
| messages | Mensagens vinculadas às conversas. |
| activities | Tarefas, compromissos e acompanhamentos comerciais. |
| pipeline_stages | Etapas do funil comercial. |
| opportunities | Informações relacionadas às oportunidades comerciais. |
| imports | Identificação e acompanhamento das importações. |
| import_records | Registros processados durante cada importação. |
| automation_rules | Configurações das regras de automação. |
| analyses | Histórico das análises realizadas pela inteligência artificial. |
| insights | Informações e recomendações resultantes das análises. |

## 4. Decisões da modelagem

### Gestão de empresas e usuários

Separamos as empresas que utilizam o sistema dos clientes cadastrados por elas. Dessa forma, cada organização poderá gerenciar suas informações de maneira independente.

Inicialmente, os perfis serão associados diretamente aos usuários, com as permissões controladas pelo backend.

### Gestão de relacionamento

Separamos clientes, interações, conversas, mensagens e atividades para preservar o histórico de relacionamento e permitir o acompanhamento das operações comerciais.

### Funil comercial

As oportunidades serão vinculadas aos clientes, aos usuários responsáveis e às respectivas etapas do funil. A separação das etapas permite organizar o processo comercial de cada empresa.

### Importação de dados

Optamos pela separação entre importações e registros importados para manter o histórico dos arquivos recebidos, o mapeamento dos campos e os resultados do processamento de cada registro.

Essa estrutura permitirá identificar inconsistências, possíveis duplicidades e a origem das informações armazenadas.

### Inteligência artificial

Separamos as análises dos insights gerados, considerando que uma mesma análise poderá produzir diferentes recomendações.

Também incluímos uma entidade para armazenar as regras de automação, permitindo configurar suas condições de acionamento.

Os insights poderão manter informações relacionadas à revisão humana e aos dados utilizados para fundamentar as recomendações.

### Dashboard

Não definimos uma entidade exclusiva para o dashboard, pois os indicadores serão calculados a partir das informações armazenadas nas entidades comerciais.

## 5. Isolamento das informações

![Isolamento multiempresa](der-v0.1-isolamento.png)

O modelo utiliza o identificador da empresa para estabelecer o vínculo entre as organizações e seus respectivos registros.

As chaves estrangeiras compostas e os mecanismos de autorização deverão impedir associações e acessos indevidos entre informações de empresas diferentes.

Também consideramos a utilização de restrições de unicidade e validação para preservar a integridade dos registros.

## 6. Fluxogramas e caso de uso

**Responsável:** Marcelo Alencar Quessada

Elaboramos quatro fluxogramas para representar os principais processos do Vértice, contemplando o gerenciamento de contatos, oportunidades comerciais, atendimento aos clientes e automações com inteligência artificial.

Também documentamos o caso de uso de cadastro de oportunidade comercial, representando as etapas necessárias para registrar uma negociação no sistema.

- [Fluxogramas e caso de uso](fluxogramas-caso-de-uso-v0.1.pdf)

## 7. Histórico de versões

| Versão | Data | Descrição |

| 0.1 | 22/12/2026 | Modelagem lógica inicial das entidades, atributos, relacionamentos e restrições de integridade. |

A modelagem representa a estrutura proposta para o banco de dados, podendo sofrer ajustes conforme a revisão dos requisitos e a implementação do sistema.

## 8. Arquivos e referências

- [Diagrama editável](der-v0.1.drawio)
- [Diagrama lógico](der-v0.1.png)
- [Diagrama de isolamento multiempresa](der-v0.1-isolamento.png)
- [Definição do escopo](../escopo/escopo.md)
- [Decisões tecnológicas](../arquitetura/decisoes-tecnologicas.md)
- [Atividade de modelagem no Trello](https://trello.com/c/a358z49h)