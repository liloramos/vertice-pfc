# Planejamento de Testes — Vértice

**Projeto:** Vértice  
**Etapa:** PFC I  
**Responsável pela elaboração dos roteiros:** Otávio Lião  
**Data do planejamento:** 18/12/2026

## 1. Objetivo

Durante a elaboração dos protótipos de baixa fidelidade do Vértice, planejamos cinco testes manuais para verificar a organização das interfaces e a navegação entre as principais funcionalidades do sistema.

Como o projeto está na etapa de prototipação, os testes são direcionados às interações representadas no Figma, sem considerar o processamento ou armazenamento de informações em banco de dados.

## 2. Ambiente de testes

- Ferramenta: Figma.
- Plataforma: Navegador web.
- Objeto de teste: Protótipo de baixa fidelidade do Vértice.
- Tipo de teste: Manual, direcionado à navegação e às interações do protótipo.

## 3. Roteiros de testes

### CT-01 — Navegação entre telas

**Objetivo:** Verificar se o usuário consegue navegar pelas principais áreas do Vértice.

**Procedimentos:**

1. Abrir a tela inicial do protótipo.
2. Clicar nas opções do menu lateral.
3. Acessar Dashboard, Contatos, Oportunidades e Configurações.

**Resultado:** Cada opção direciona o usuário à tela correspondente.

### CT-02 — Recuperação de senha

**Objetivo:** Verificar o fluxo visual de recuperação de senha.

**Procedimentos:**

1. Acessar a tela de login.
2. Clicar na opção Esqueci minha senha.
3. Informar um e-mail, caso o protótipo permita o preenchimento.
4. Clicar no botão de envio.

**Resultado:** O protótipo apresenta uma mensagem de confirmação do envio das instruções de recuperação de senha.

### CT-03 — Cadastro de contato

**Objetivo:** Verificar a organização do formulário e o fluxo de cadastro de contatos.

**Procedimentos:**

1. Acessar a área de Contatos.
2. Clicar em Novo contato.
3. Conferir os campos disponíveis no formulário.
4. Preencher os campos, caso o protótipo permita.
5. Clicar em Salvar.

**Resultado:** O protótipo apresenta o comportamento previsto para o cadastro, como o direcionamento para outra tela ou a exibição de uma mensagem de confirmação.

### CT-04 — Cadastro de oportunidade

**Objetivo:** Verificar o fluxo de criação de uma oportunidade comercial.

**Procedimentos:**

1. Acessar a área de Oportunidades.
2. Clicar em Nova oportunidade.
3. Conferir os campos disponíveis no formulário.
4. Interagir com os botões de cadastro.

**Resultado:** O formulário apresenta as informações necessárias para o cadastro da oportunidade e os elementos interativos seguem o comportamento definido na prototipação.

### CT-05 — Alteração de configurações

**Objetivo:** Verificar a navegação e as opções de personalização disponíveis no sistema.

**Procedimentos:**

1. Acessar a área de Configurações.
2. Selecionar a opção Aparência.
3. Interagir com as opções de tema.
4. Clicar em Salvar, caso esteja disponível.

**Resultado:** O protótipo representa a alteração da aparência ou apresentar a mensagem de confirmação correspondente.

## 4. Critérios de avaliação

Os testes consideram a organização das interfaces, a disponibilidade dos elementos necessários para cada operação, a coerência da navegação e a apresentação das mensagens de confirmação.

Nesta etapa, não serão avaliados o armazenamento de dados, o envio real de e-mails, a autenticação ou o processamento das regras de negócio, pois essas funcionalidades dependem da implementação do sistema.

## 5. Continuidade dos testes

Os roteiros servirão como referência para a revisão dos protótipos e poderão ser adaptados durante a implementação do Vértice no PFC II, quando será possível avaliar o funcionamento das funcionalidades e sua conformidade com os requisitos especificados.

## 6. Referências

- [Atividade de planejamento no Trello](https://trello.com/c/KPv6rIm8)
- [Projeto no Figma](https://www.figma.com/file/zsaj2N9kxgf7nfl4DggaMe?node-id=0:1&locale=en&type=design)
- [Histórico dos protótipos](../docs/prototipos/README.md)
- [Definição do escopo](../docs/escopo/escopo.md)