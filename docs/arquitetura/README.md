# Arquitetura do Sistema — Vértice

**Projeto:** Vértice  
**Etapa:** PFC I  
**Responsável:** Murilo César Ramos Melo  

## 1. Arquitetura proposta

Definimos uma arquitetura de monólito modular para o Vértice, considerando a separação das responsabilidades do sistema e a possibilidade de evolução incremental dos módulos.

A estrutura possui um frontend desenvolvido com React e TypeScript, um backend em PHP com Laravel e um banco de dados PostgreSQL. A comunicação entre frontend e backend será realizada por meio de uma API REST.

## 2. Diagrama de arquitetura

![Arquitetura do Vértice](arquitetura-v0.1.png)

## 3. Organização das camadas

### Camada de apresentação

Responsável pelas interfaces utilizadas pelos usuários, incluindo formulários, navegação, acompanhamento comercial e visualização dos indicadores.

### Camada de aplicação

Responsável pelo recebimento das requisições, autenticação, autorização, validação das informações e direcionamento das operações aos respectivos módulos.

### Camada de regras de negócio

Responsável pelo processamento das funcionalidades do Vértice, organizadas nos módulos de gestão de acesso, relacionamento com clientes, funil comercial, importação de dados, indicadores e inteligência artificial.

### Camada de persistência

Responsável pela comunicação com o banco de dados, utilizando o Eloquent ORM para realizar consultas, operações de armazenamento e transações.

## 4. Importação de dados

Os arquivos CSV serão enviados pelo frontend e processados pelo backend, que realizará o mapeamento, a validação e a normalização das informações antes de seu armazenamento.

## 5. Integração com inteligência artificial

O backend será responsável por consultar os dados da empresa, calcular os indicadores e organizar as informações utilizadas como contexto para a inteligência artificial.

A comunicação com a API da OpenAI será realizada pelo backend. As respostas serão validadas antes de serem apresentadas aos usuários como insights e recomendações comerciais.

Operações que demandem maior tempo de processamento poderão utilizar os mecanismos de filas do Laravel.

## 6. Segurança

Os mecanismos de autenticação, autorização e isolamento das informações serão considerados em todas as operações.

As credenciais dos serviços externos permanecerão no backend, e as análises realizadas pela inteligência artificial deverão utilizar somente as informações necessárias ao contexto da solicitação.

## 7. Histórico de versões

| Versão | Data | Descrição |

| 0.1 | 22/12/2026 | Definição inicial da arquitetura, camadas, módulos e integrações. |

## 8. Referências

- [Diagrama editável](arquitetura-v0.1.drawio)
- [Decisões tecnológicas](decisoes-tecnologicas.md)
- [Modelagem de dados](../modelagem/README.md)
- [Definição do escopo](../escopo/escopo.md)

A arquitetura proposta será utilizada como referência durante a implementação e será evoluida conforme os resultados das experimentações técnicas.