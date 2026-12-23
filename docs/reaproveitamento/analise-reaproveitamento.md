# Análise de Reaproveitamento — Vértice

**Projeto:** Vértice  
**Etapa:** PFC I  
**Responsável:** Murilo César Ramos Melo

## 1. Contextualização

Antes da reformulação do escopo do Vértice, desenvolvemos uma aplicação direcionada à gestão operacional de um restaurante, utilizando tecnologias e componentes relacionados à gestão de clientes, usuários, atendimento e inteligência artificial.

Com a redefinição do produto para um CRM generalista, identificamos a possibilidade de reaproveitar parte dessa implementação, considerando principalmente os componentes que possuem relação direta com o novo escopo.

Optamos pela criação de um novo repositório para separar as duas propostas e evitar que funcionalidades específicas de restaurante fossem incorporadas à estrutura do Vértice.

## 2. Identificação do código de origem

**Repositório anterior:** https://github.com/liloramos/Vertice

**Repositório acadêmico:** https://github.com/liloramos/vertice-pfc

**Branch analisada:** main

**Commit de referência:** [99ba7d3](https://github.com/liloramos/Vertice/commit/99ba7d3f05f4970fa3f79194baaf5fa1ffc7794b)

## 3. Tecnologias da implementação anterior

A implementação anterior utiliza PHP e Laravel no backend, React e TypeScript no frontend e Vite como ferramenta de desenvolvimento e construção da interface.

A estrutura também possui serviços de integração com inteligência artificial e mecanismos de autenticação e controle de permissões.

Essas tecnologias serão consideradas durante a definição da arquitetura do novo Vértice, levando em consideração a experiência adquirida durante o desenvolvimento anterior.

## 4. Análise dos componentes

Durante a análise do código, identificamos os seguintes componentes candidatos ao reaproveitamento.

### 4.1. Autenticação

Arquivos analisados:

- `backend/app/Http/Controllers/Api/AppSessionController.php`
- `frontend/src/features/auth/AuthContext.tsx`

A implementação anterior possui mecanismos de autenticação, gerenciamento de sessões e identificação dos usuários autenticados.

Pretendemos aproveitar essa estrutura, adaptando os serviços de comunicação entre frontend e backend e removendo as dependências relacionadas aos módulos operacionais anteriores.

### 4.2. Usuários e permissões

Arquivos analisados:

- `backend/app/Models/User.php`
- `backend/app/Models/Role.php`
- `backend/app/Models/Permission.php`
- `backend/app/Services/Users/UserAccessGovernanceService.php`

Os componentes possuem mecanismos de associação entre usuários, empresas, papéis e permissões.

Identificamos a necessidade de remover os relacionamentos com pedidos, pagamentos, entregas e impressão, além de redefinir os perfis e permissões conforme os requisitos do novo CRM.

### 4.3. Gestão de empresas

Arquivos analisados:

- `backend/app/Models/Company.php`
- `backend/app/Http/Controllers/Api/Concerns/ResolvesOperationalCompany.php`

A estrutura anterior permite relacionar usuários e clientes a uma empresa.

Entretanto, a entidade Company possui dependências de produtos, cardápios, pedidos, pagamentos e outras funcionalidades operacionais.

O mecanismo de identificação da empresa também possui uma referência específica ao Restaurante Sol, que deverá ser removida.

Pretendemos preservar o conceito de associação das informações à empresa, reformulando a entidade e os mecanismos de controle de acesso para garantir o isolamento dos dados entre organizações.

### 4.4. Gestão de clientes

Arquivos analisados:

- `backend/app/Models/Customer.php`
- `backend/app/Http/Controllers/Api/CustomerOperationsController.php`
- `frontend/src/features/clientes/CustomerEditor.tsx`

A implementação possui recursos de cadastro, consulta e atualização de clientes, incluindo informações de identificação e contato.

Foram identificadas dependências relacionadas a endereços, pagamentos, pedidos, créditos e integração com WhatsApp.

Esses componentes deverão ser adaptados para atender ao cadastro generalista de pessoas e empresas, histórico de relacionamento e associação com oportunidades comerciais.

### 4.5. Conversas e mensagens

Arquivos analisados:

- `backend/app/Models/Conversation.php`
- `backend/app/Models/Message.php`
- `backend/app/Services/Conversations/ConversationWorkflowService.php`

A estrutura anterior permite organizar conversas e mensagens vinculadas aos clientes.

Identificamos dependências relacionadas ao processamento de pedidos, pagamentos, impressão e integração com WhatsApp.

Pretendemos aproveitar os conceitos de associação entre clientes, conversas e mensagens, reformulando os serviços para que não dependam dos processos operacionais de restaurante.

### 4.6. Inteligência artificial

Arquivos analisados:

- `backend/app/Services/Ai/ConversationCopilotContextBuilder.php`
- `backend/app/Services/Ai/Providers/OpenAiConversationCopilotProvider.php`

A implementação anterior possui mecanismos de construção de contexto, comunicação com serviços de inteligência artificial e tratamento das respostas recebidas.

Entretanto, o contexto e as instruções utilizadas pela IA foram desenvolvidos especificamente para o atendimento de um restaurante, considerando cardápios, produtos, pedidos e pagamentos.

O reaproveitamento será direcionado aos mecanismos de integração, organização do contexto e tratamento das respostas, enquanto as instruções, estruturas de resposta e regras de análise deverão ser reformuladas conforme a proposta do Vértice.

### 4.7. Dashboard e interfaces

Arquivos analisados:

- `frontend/src/features/dashboard/DashboardPage.tsx`
- `frontend/src/features/auth/AuthContext.tsx`
- `frontend/src/features/clientes/CustomerEditor.tsx`
- `frontend/src/services/crm.service.ts`

A implementação anterior possui componentes de interface, formulários, indicadores e serviços de comunicação com o backend.

O dashboard está relacionado principalmente aos indicadores operacionais do restaurante, enquanto o serviço de comunicação concentra operações de diferentes módulos.

Pretendemos avaliar o reaproveitamento dos componentes visuais genéricos e reorganizar os serviços conforme os módulos definidos para o novo CRM.

## 5. Direcionamento dos componentes

| Componente | Direcionamento | Justificativa |
| --- | --- | --- |
| Autenticação | Adaptar | Possui mecanismos de acesso e gerenciamento de sessões. |
| Usuários | Adaptar | Necessita remover relacionamentos operacionais. |
| Empresas | Adaptar | Necessita generalização e revisão do isolamento dos dados. |
| Papéis e permissões | Adaptar | Necessita adequação aos novos perfis de acesso. |
| Clientes | Adaptar | Possui estrutura de cadastro que poderá ser aproveitada. |
| Conversas e mensagens | Adaptar | Necessita desacoplamento dos serviços operacionais. |
| Integração com IA | Reaproveitamento parcial | Os mecanismos de integração poderão ser avaliados, mas o contexto deverá ser reformulado. |
| Componentes de interface | Reaproveitamento parcial | Elementos genéricos poderão ser utilizados nas novas interfaces. |
| Dashboard | Reformular | Os indicadores deverão representar o desempenho comercial. |
| Funil comercial | Desenvolver | Necessita estrutura própria de oportunidades e etapas. |
| Importação de dados | Desenvolver | Deverá receber, validar e organizar dados externos. |
| Insights comerciais | Desenvolver | Deverá interpretar os dados disponíveis no CRM. |

## 6. Componentes fora do novo escopo

Os seguintes módulos não serão incorporados à implementação inicial do Vértice:

- Cardápios e gerenciamento de produtos de restaurante.
- Processamento operacional de pedidos.
- Controle de pagamentos e comprovantes.
- Operação de caixa.
- Controle de créditos de clientes.
- Entregas e logística.
- Impressão de comandas.
- Configurações específicas de restaurante.
- Automações direcionadas à elaboração de pedidos.

A exclusão desses componentes do novo projeto não impede que informações provenientes de outros sistemas operacionais sejam importadas para fins de análise comercial.

## 7. Estratégia de reaproveitamento

O reaproveitamento será realizado de forma incremental, considerando as seguintes etapas:

1. Identificar os componentes relacionados ao novo escopo.
2. Analisar suas dependências e responsabilidades.
3. Remover referências aos módulos operacionais anteriores.
4. Adaptar os componentes aos requisitos do Vértice.
5. Registrar a origem dos componentes reaproveitados.
6. Validar as funcionalidades após sua integração ao novo projeto.

Não serão transferidos bancos de dados de produção, credenciais, informações pessoais de clientes ou configurações particulares do restaurante.

Os componentes reaproveitados deverão possuir registros de origem e adaptação, permitindo distinguir as funcionalidades provenientes da implementação anterior das funcionalidades desenvolvidas durante o projeto acadêmico.

## 8. Resultado da análise

Identificamos que parte da estrutura técnica anterior poderá contribuir para o desenvolvimento do Vértice, principalmente nos aspectos de autenticação, gerenciamento de usuários, controle de acesso, cadastro de clientes e integração com inteligência artificial.

Entretanto, as dependências encontradas justificam a criação de uma estrutura independente, direcionada exclusivamente ao novo escopo.

A análise realizada nesta etapa corresponde à avaliação estática do código-fonte. A transferência, adaptação e validação dos componentes serão realizadas durante a implementação do sistema.