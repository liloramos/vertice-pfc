# Arquitetura do Sistema — Vértice

**Projeto:** Vértice  
**Etapa:** PFC I  
**Responsável:** Murilo César Ramos Melo  

## 1. Arquitetura proposta

Definimos uma arquitetura de monólito modular para o Vértice, considerando a separação das responsabilidades do sistema e a possibilidade de evolução incremental dos módulos.

No PFC I, o backend em PHP e Laravel utiliza PostgreSQL e disponibiliza uma [API REST](../../backend/api.md) para uso local. O frontend permanece na etapa de prototipação no Figma. Para o PFC II, prevemos a implementação das interfaces em React e TypeScript e sua integração com a API.

## 2. Diagrama de arquitetura

O diagrama representa a arquitetura proposta para o sistema, incluindo componentes previstos para o PFC II.

![Arquitetura do Vértice](arquitetura-v0.1.png)

## 3. Organização das camadas

### Camada de apresentação

Os [protótipos](../prototipos/README.md) representam os formulários, a navegação, o acompanhamento comercial e a visualização dos indicadores.

### Camada de aplicação

Responsável pelo recebimento das requisições, autenticação, autorização, validação das informações e direcionamento das operações aos respectivos módulos.

### Camada de regras de negócio

Responsável pelo processamento das funcionalidades do Vértice, organizadas nos módulos de gestão de acesso, relacionamento com clientes, funil comercial, importação de dados, indicadores e inteligência artificial.

### Camada de persistência

Responsável pela comunicação com o banco de dados, utilizando o Eloquent ORM para realizar consultas, operações de armazenamento e transações.

## 4. Importação de dados

A prova de conceito recebe o CSV pela API, com campos fixos. O backend valida os dados, armazena a prévia e verifica novamente os e-mails antes de gravar os contatos. O envio pela interface e o mapeamento de colunas pelo usuário estão previstos para o PFC II.

## 5. Integração com inteligência artificial

O backend será responsável por consultar os dados da empresa, calcular os indicadores e organizar as informações utilizadas como contexto para a inteligência artificial.

A comunicação com a API da OpenAI será realizada pelo backend. As respostas serão validadas antes de serem apresentadas aos usuários como insights e recomendações comerciais.

Operações que demandem maior tempo de processamento poderão utilizar os mecanismos de filas do Laravel.

## 6. Segurança

A API utiliza tokens do Laravel Sanctum. Nas rotas protegidas, o backend verifica a conta, a empresa e o perfil do usuário. As consultas e alterações ficam restritas à empresa vinculada à conta.

As credenciais dos serviços externos permanecerão no backend, e as análises realizadas pela inteligência artificial deverão utilizar somente as informações necessárias ao contexto da solicitação.

## 7. Histórico de versões

| Versão | Data | Descrição |
| --- | --- | --- |
| 0.1 | 22/12/2026 | Definição inicial da arquitetura, camadas, módulos e integrações. |

## 8. Referências

- [Diagrama editável](arquitetura-v0.1.drawio)
- [Decisões tecnológicas](decisoes-tecnologicas.md)
- [Modelagem de dados](../modelagem/README.md)
- [Definição do escopo](../escopo/escopo.md)

A arquitetura poderá ser ajustada conforme os resultados das experimentações técnicas.
