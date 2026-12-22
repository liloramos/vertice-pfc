# Definição do Escopo — Vértice

**Projeto:** Vértice  
**Curso:** Engenharia de Software - UniEVANGÉLICA  
**Etapa:** PFC I  
**Versão:** 0.1  

## 1. Identificação do produto

O Vértice é uma aplicação web de gestão de relacionamento com clientes (CRM) com integração de inteligência artificial, que tem como objetivo centralizar, organizar e analisar informações comerciais de empresas de diferentes segmentos.

A proposta do sistema é permitir que empresas aproveitem tanto os dados registrados diretamente na plataforma quanto informações provenientes de outras aplicações, transformando esses dados em indicadores e insights que auxiliem na compreensão do relacionamento com seus clientes e na tomada de decisões.

A estrutura permitirá a utilização por diferentes organizações que necessitem gerenciar clientes, relacionamentos e oportunidades comerciais.

## 2. Objetivo do sistema

O principal objetivo do Vértice é facilitar a gestão do relacionamento com clientes e proporcionar uma visão mais ampla das informações comerciais de uma empresa.

Além das funcionalidades tradicionais de um CRM, buscamos explorar a utilização da inteligência artificial como uma ferramenta de apoio à análise de dados, permitindo identificar informações relevantes que poderiam passar despercebidas durante uma análise manual.

Pretendemos desenvolver uma solução que não apenas armazene informações, mas que também ajude os usuários a compreender e utilizar esses dados de maneira estratégica para compreender melhor o próprio negócio e identificar oportunidades de melhoria.

## 3. Problemas identificados

A concepção do Vértice parte da identificação inicial dos seguintes problemas:

- Informações de clientes distribuídas entre diferentes sistemas, planilhas e ferramentas.
- Dificuldade de acompanhar o histórico de relacionamento com clientes.
- Perda de oportunidades comerciais por falta de acompanhamento.
- Retrabalho na organização e consulta de informações.
- Dificuldade de aproveitar dados já existentes em outras aplicações.
- Falta de indicadores consolidados para apoiar decisões comerciais.
- Dificuldade de identificar padrões e oportunidades a partir dos dados disponíveis.
- Dependência de análises manuais que demandam tempo dos gestores.

Esses problemas levantamos de acordo com hipóteses iniciais e pesquisa com empresários que seriam possíveis usuários do Vértice.

## 4. Público-alvo

O público-alvo do Vértice será composto principalmente por pequenas e médias empresas, gestores, empresários, prestadores de serviços e profissionais de áreas comerciais que necessitem organizar informações sobre clientes e utilizar esses dados para melhorar seus processos de relacionamento.

Inicialmente, consideramos dois perfis principais de utilização:

**Gestor:** responsável pelo acompanhamento dos indicadores, análise das informações, gerenciamento dos usuários e tomada de decisões.

**Operador comercial:** responsável pelo gerenciamento dos clientes, registro de interações, acompanhamento de oportunidades e importação de informações.

Os perfis e suas respectivas permissões foram detalhados durante o levantamento dos requisitos do sistema.

## 5. Funcionalidades contempladas

O escopo inicial do Vértice está organizado em seis módulos principais.

### 5.1. Gestão de acesso

Responsável pela autenticação dos usuários e pelo controle de acesso às funcionalidades e informações da plataforma.

Funcionalidades:

- Autenticação de usuários.
- Gerenciamento de usuários.
- Associação dos usuários às respectivas empresas.
- Definição de perfis e permissões.
- Isolamento das informações entre empresas.

### 5.2. Gestão de clientes

Responsável pela centralização das informações relacionadas aos clientes e ao histórico de relacionamento com a empresa.

Funcionalidades:

- Cadastro de clientes.
- Consulta e atualização de informações.
- Organização e classificação dos clientes.
- Registro de interações.
- Visualização do histórico de relacionamento.
- Associação de informações externas ao perfil do cliente.

### 5.3. Funil comercial

Responsável pelo acompanhamento das oportunidades comerciais e suas respectivas etapas.

Funcionalidades:

- Registro de oportunidades comerciais.
- Associação de oportunidades aos clientes.
- Organização das etapas do funil.
- Movimentação de oportunidades entre etapas.
- Acompanhamento de negociações.
- Identificação de oportunidades ganhas, perdidas ou em andamento.

### 5.4. Importação de dados

Responsável pelo recebimento e organização de informações provenientes de fontes externas.

Funcionalidades:

- Importação de informações por arquivos CSV.
- Identificação e validação dos dados recebidos.
- Mapeamento dos campos importados.
- Identificação de inconsistências e possíveis duplicidades.
- Organização das informações em estruturas compatíveis com o CRM.
- Associação dos registros aos clientes, interações ou oportunidades correspondentes.

Inicialmente, a utilização de arquivos CSV permitirá trabalhar com dados provenientes de diferentes aplicações sem depender da implementação de integrações específicas para cada sistema.

### 5.5. Dashboard analítico

Responsável pela apresentação de informações consolidadas sobre o relacionamento com clientes e o desempenho comercial da empresa.

Funcionalidades:

- Visualização de indicadores comerciais.
- Acompanhamento da quantidade de clientes.
- Acompanhamento das oportunidades comerciais.
- Visualização das etapas do funil.
- Consulta de indicadores de conversão.
- Identificação de informações relevantes para os gestores.

### 5.6. Inteligência artificial

Responsável por auxiliar na interpretação dos dados registrados e importados pela plataforma.

Funcionalidades:

- Análise contextual das informações da empresa.
- Identificação de padrões nos dados disponíveis.
- Geração de insights comerciais.
- Identificação de oportunidades que necessitem de acompanhamento.
- Identificação de clientes com baixa frequência de relacionamento.
- Apresentação de sugestões que auxiliem na tomada de decisões.

As informações geradas pela inteligência artificial deverão ser fundamentadas nos dados disponíveis e apresentadas como apoio ao usuário, mantendo a decisão final sob responsabilidade humana.

A definição da abordagem tecnológica utilizada nesse módulo será realizada durante a pesquisa e experimentação técnica do projeto.

## 6. Funcionalidades fora do escopo

Para manter o projeto viável e direcionado à sua proposta principal, não fazem parte do escopo inicial:

- Gestão operacional de restaurantes.
- Gerenciamento de cardápios.
- Controle de cozinha.
- Operação de caixa.
- Processamento operacional de pedidos.
- Controle de estoque.
- Gestão financeira completa.
- Emissão de documentos fiscais.
- Gestão logística e de entregas.
- Desenvolvimento de um ERP completo.
- Treinamento de um modelo próprio de inteligência artificial.
- Execução autônoma de decisões comerciais pela inteligência artificial.

Informações provenientes desses processos serão utilizadas como fontes externas de dados, desde que sejam relevantes para a análise comercial e para o relacionamento com clientes.

## 7. Diferencial tecnológico

O diferencial pretendido pelo Vértice está na integração entre as funcionalidades de um CRM tradicional e a capacidade de transformar informações provenientes de diferentes fontes em conhecimento útil para a empresa.

A intenção é desenvolver uma solução capaz de compreender o contexto dos dados disponíveis, identificar padrões e apresentar informações relevantes para os gestores.

Dessa forma, além de centralizar informações, o sistema deverá auxiliar na identificação de oportunidades, dificuldades e comportamentos relacionados aos clientes e aos processos comerciais.

O desafio tecnológico do projeto consiste em investigar como receber, organizar e interpretar dados provenientes de diferentes aplicações, utilizando inteligência artificial para gerar insights coerentes com o contexto de cada empresa.

A solução não dependerá necessariamente do treinamento de um modelo próprio. Serão estudadas alternativas tecnológicas que permitam utilizar os dados da organização como contexto para as análises realizadas.

## 8. Reaproveitamento do projeto anterior

Antes da reformulação do escopo acadêmico, foram desenvolvidas funcionalidades relacionadas à gestão operacional de um restaurante, incluindo recursos de cadastro de clientes, atendimento e relacionamento.

Após as orientações recebidas na banca e na reunião de adequação do projeto, optamos por separar a proposta do Vértice das funcionalidades operacionais específicas daquele segmento.

O projeto anterior será mantido como referência técnica. Componentes relacionados ao funcionamento de um CRM serão avaliados para reaproveitamento, estando alinhados ao novo escopo e devidamente desacoplados das funcionalidades de restaurante.

## 9. Delimitação entre PFC I e PFC II

### PFC I

Nesta etapa, o foco está na concepção e especificação do projeto, contemplando:

- Definição e delimitação do escopo.
- Identificação do público-alvo e dos problemas.
- Pesquisa com potenciais usuários.
- Levantamento de requisitos e regras de negócio.
- Elaboração de protótipos de baixa fidelidade.
- Modelagem dos processos e informações.
- Pesquisa das tecnologias.
- Definição inicial da arquitetura.
- Planejamento da qualidade e segurança.
- Experimentações técnicas iniciais, quando viáveis.

### PFC II

Na próxima etapa, o objetivo será evoluir a proposta para uma solução funcional, contemplando:

- Implementação do núcleo do CRM.
- Desenvolvimento do funil comercial.
- Implementação da importação e organização de dados.
- Desenvolvimento dos indicadores comerciais.
- Integração dos mecanismos de inteligência artificial.
- Implementação dos controles de segurança.
- Execução dos testes e validação das funcionalidades.
- Avaliação dos resultados obtidos.

## 10. Diagrama de escopo

O diagrama apresenta os limites do Vértice, seus principais módulos, os perfis de usuários e as fontes externas de informação.

![Diagrama de escopo do Vértice](escopo-v0.1.png)

O arquivo editável do diagrama está disponível em [escopo-v0.1.drawio](escopo-v0.1.drawio).

## 11. Considerações finais

A definição deste escopo tem como objetivo estabelecer uma referência comum para o desenvolvimento das atividades, garantindo que os requisitos, protótipos, diagramas e decisões tecnológicas estejam alinhados à proposta do Vértice.

O projeto será desenvolvido de forma incremental, priorizando inicialmente as funcionalidades essenciais de um CRM generalista e evoluindo posteriormente os recursos relacionados à integração de dados e à inteligência artificial.

O escopo poderá ser refinado conforme os resultados das pesquisas, as orientações acadêmicas e as necessidades identificadas durante o desenvolvimento.