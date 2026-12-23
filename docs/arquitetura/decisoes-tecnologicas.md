# Decisões Tecnológicas — Vértice

**Projeto:** Vértice  
**Etapa:** PFC I  
**Responsável:** Murilo César Ramos Melo

## 1. Objetivo

Durante a definição das tecnologias do Vértice, consideramos a experiência adquirida na implementação anterior, a possibilidade de reaproveitamento de componentes e as necessidades relacionadas ao novo escopo do produto.

Buscamos estabelecer uma estrutura que facilite o desenvolvimento incremental do CRM e permita trabalhar com a importação de dados externos e a geração de insights utilizando inteligência artificial.

## 2. Análise das alternativas

| Componente | Alternativas consideradas | Tecnologia proposta |
| --- | --- | --- |
| Frontend | React, Vue.js e Angular | React com TypeScript |
| Backend | Laravel, Node.js e FastAPI | PHP com Laravel |
| Banco de dados | PostgreSQL, MySQL e MongoDB | PostgreSQL |
| Importação de dados | PHP, serviço em Python e processamento por IA | Processamento em PHP |
| Inteligência artificial | API de modelos de linguagem, modelos locais e análise baseada em regras | API da OpenAI combinada com análise determinística |
| Arquitetura | Monólito modular e microsserviços | Monólito modular |

As alternativas foram consideradas em relação à complexidade de implementação, manutenção, infraestrutura necessária, experiência técnica e adequação às funcionalidades previstas.

## 3. Frontend

O frontend será desenvolvido utilizando React e TypeScript.

Optamos pela continuidade dessas tecnologias devido à experiência adquirida durante o desenvolvimento anterior e à possibilidade de reaproveitar componentes de interface.

O React permite organizar as interfaces em componentes, enquanto o TypeScript auxilia na definição dos tipos de dados utilizados na comunicação entre os módulos e na identificação de inconsistências durante o desenvolvimento.

## 4. Backend

O backend será desenvolvido utilizando PHP e Laravel, sendo responsável pelo processamento das regras de negócio, autenticação, autorização, gerenciamento dos dados e comunicação com serviços externos.

Consideramos a utilização de outras tecnologias, como Node.js e FastAPI, entretanto a manutenção do Laravel permite aproveitar o conhecimento adquirido anteriormente e avaliar o reaproveitamento dos mecanismos de autenticação, gerenciamento de usuários e controle de acesso.

A comunicação com o frontend será realizada por meio de uma API REST.

## 5. Banco de dados

Propomos a utilização do PostgreSQL como sistema gerenciador de banco de dados.

A escolha está relacionada à natureza das informações do CRM, considerando os relacionamentos entre empresas, usuários, clientes, oportunidades, interações e registros de importação.

O PostgreSQL também oferece recursos para integridade referencial, transações e armazenamento de informações semiestruturadas quando necessário.

O isolamento das informações entre empresas será considerado na modelagem dos dados e nos mecanismos de autorização do backend, podendo ser complementado por políticas de segurança no banco de dados.

## 6. Importação de dados externos

Para a implementação inicial, definimos o formato CSV como meio de recebimento de dados provenientes de outras aplicações.

Consideramos a utilização de um serviço independente em Python para o processamento dos arquivos. Entretanto, inicialmente pretendemos realizar esse processamento no próprio backend, utilizando os recursos disponíveis no PHP e no Laravel, evitando a necessidade de manter uma infraestrutura adicional.

O processo de importação deverá contemplar:

- Recebimento e leitura do arquivo.
- Identificação dos campos disponíveis.
- Mapeamento dos campos para a estrutura do CRM.
- Validação e normalização das informações.
- Identificação de possíveis duplicidades.
- Apresentação dos registros válidos e inconsistentes.
- Confirmação e armazenamento das informações.

Os dados importados deverão manter uma referência à sua origem, permitindo identificar os registros provenientes de cada importação.

## 7. Inteligência artificial

Para a integração com inteligência artificial, consideramos a utilização de modelos disponibilizados por API, modelos executados localmente e mecanismos de análise baseados exclusivamente em regras.

Inicialmente, propomos utilizar a API da OpenAI devido à experiência adquirida na implementação anterior e à possibilidade de trabalhar com respostas estruturadas.

A execução de modelos locais representa uma alternativa que poderá ser avaliada posteriormente, considerando os recursos computacionais necessários e a qualidade dos resultados obtidos.

A abordagem será baseada na combinação entre processamento determinístico e inteligência artificial.

O backend será responsável pela consulta das informações e pelo cálculo dos indicadores comerciais. Os dados relevantes serão organizados e fornecidos como contexto para o modelo de linguagem, que será responsável por auxiliar na interpretação dos resultados e na geração de insights.

As respostas deverão possuir uma estrutura definida, permitindo que o sistema valide as informações recebidas antes de apresentá-las ao usuário.

A inteligência artificial não possuirá acesso irrestrito ao banco de dados nem autorização para realizar alterações nos registros ou executar decisões comerciais de forma autônoma.

## 8. Processamento de tarefas

Operações como importações maiores e solicitações de análise por inteligência artificial poderão ser executadas em segundo plano utilizando os mecanismos de filas do Laravel.

Essa abordagem permite separar operações que possuem maior tempo de processamento das requisições utilizadas na navegação do usuário.

A necessidade de infraestrutura adicional será avaliada conforme o volume de dados e os resultados dos testes.

## 9. Organização da arquitetura

Propomos uma arquitetura de monólito modular, mantendo o backend em uma única aplicação, organizada internamente conforme as responsabilidades de cada módulo.

Consideramos a utilização de microsserviços, entretanto essa abordagem aumentaria a complexidade de comunicação, configuração e manutenção do sistema durante o desenvolvimento acadêmico.

A separação interna dos módulos permitirá evoluir as funcionalidades de maneira independente e avaliar posteriormente a necessidade de distribuir determinados serviços.

## 10. Segurança e tratamento das informações

Os mecanismos de autenticação, autorização e isolamento dos dados deverão ser aplicados durante a implementação dos módulos.

As credenciais utilizadas na comunicação com serviços externos deverão permanecer no backend e não serão disponibilizadas no frontend ou publicadas no repositório.

Para as análises realizadas por inteligência artificial, deverão ser encaminhadas somente as informações necessárias ao contexto da solicitação, considerando a proteção dos dados pessoais e comerciais, as condições de tratamento pelo provedor e os requisitos de privacidade do projeto. 

## 11. Referências técnicas

- React: https://react.dev/learn/typescript
- Laravel — Autorização: https://laravel.com/php/docs/authorization
- Laravel — Validação: https://laravel.com/php/docs/validation
- Laravel — Filas: https://laravel.com/php/docs/13.x/queues
- PostgreSQL: https://www.postgresql.org/docs/18/ddl-rowsecurity.html
- PHP — Processamento de CSV: https://www.php.net/manual/pt_BR/function.fgetcsv.php
- Python — Processamento de CSV: https://docs.python.org/3/library/csv.html
- OpenAI — Respostas estruturadas: https://developers.openai.com/api/docs/guides/structured-outputs
- OpenAI — Tratamento de dados: https://developers.openai.com/api/docs/guides/your-data
- Ollama — Execução de modelos: https://docs.ollama.com/quickstart  