# API local — Vértice

## 1. Acesso pelo Postman

Inicie o PostgreSQL e o Laravel e defina a senha de uma [conta fictícia](README.md#3-dados-disponíveis). Crie uma variável local `base_url` com o valor `http://127.0.0.1:8000/api`. Use `Accept: application/json`. Para corpos JSON, selecione **Body → raw → JSON**. Use **No Auth** nas duas rotas públicas.

| Método | Caminho | Parâmetros e retorno |
| --- | --- | --- |
| GET | `/health` | Disponibilidade da aplicação, sem consulta ao banco. |
| POST | `/login` | Corpo com `email` e `password`. Retorna `access_token`, `token_type` e `expires_at`. Limite de dez requisições por minuto por IP. |
| GET | `/me` | Identificador, nome, e-mail, perfil e empresa do usuário autenticado. |
| POST | `/logout` | Sem corpo. Revoga o token usado na requisição e retorna 204. |

Para o login, envie `POST {{base_url}}/login`. Informe a senha pelo Postman Vault ou por uma variável secreta local. O exemplo usa a variável `senha_local`.

```json
{
  "email": "admin.alfa@example.test",
  "password": "{{senha_local}}"
}
```

Nas demais rotas protegidas, incluindo `/me` e `/logout`, selecione **Authorization → Bearer Token** e informe o valor de `access_token`, sem repetir o prefixo `Bearer`. O token expira em duas horas. Mantenha senhas e tokens fora de coleções exportadas, ambientes compartilhados e registros de testes.

A API consulta a conta e a empresa a cada requisição protegida. Ambas precisam estar ativas. O token está vinculado à empresa de emissão. O campo `company_id` é definido pelo servidor e rejeitado como parâmetro do cliente.

## 2. Clientes

Administrador, Gerente e Operador têm acesso aos clientes e às oportunidades da própria empresa. Os identificadores indicados entre chaves devem ser substituídos pelos valores retornados pela API.

| Método | Caminho | Parâmetros e retorno |
| --- | --- | --- |
| GET | `/customers` | Lista paginada em `data`, com 20 itens por página. Aceita `?page=2`. |
| POST | `/customers` | Cria um contato e retorna 201. Exige `name` e `type`. |
| GET | `/customers/{id}` | Retorna os dados do cliente. |
| PATCH | `/customers/{id}` | Altera apenas os campos informados. Exige ao menos um campo reconhecido. |

| Campo | Formato |
| --- | --- |
| `name` | Nome ou razão social, até 160 caracteres. |
| `type` | `person` para pessoa ou `company` para empresa. |
| `email` | Endereço de e-mail com até 254 caracteres. |
| `phone` | Até 30 caracteres, com dígitos, espaços, parênteses, hífen e prefixo `+` opcional. |
| `document` | Texto de até 20 caracteres. |
| `source`, `classification` | Até 80 caracteres por campo. |
| `notes` | Texto de até 5.000 caracteres. |
| `responsible_id` | ID de usuário ativo da mesma empresa. O próprio ID consta em `/me`. |

Os campos opcionais aceitam `null`. Em uma atualização, omitir um campo preserva o valor atual.

## 3. Oportunidades

| Método | Caminho | Parâmetros e retorno |
| --- | --- | --- |
| GET | `/pipeline-stages` | Etapas da empresa, em ordem de posição. |
| GET | `/opportunities` | Lista paginada em `data`, com 20 itens por página. Aceita `?page=2`. |
| POST | `/opportunities` | Cria uma oportunidade em andamento (`open`) e retorna 201. |
| GET | `/opportunities/{id}` | Dados da oportunidade e histórico em `movements`, em ordem de registro. |
| POST | `/opportunities/{id}/move` | Corpo com `stage_id` da nova etapa. A etapa precisa ser diferente da atual. |
| POST | `/opportunities/{id}/close` | Corpo com `status` e o campo obrigatório para o resultado escolhido. |

O cadastro exige `title` (até 160 caracteres), `customer_id`, `responsible_id`, `stage_id` e `estimated_value`. O cliente, o responsável ativo e a etapa devem pertencer à empresa autenticada. Os campos opcionais são `description` (até 5.000 caracteres), `source` (até 80) e `expected_close_at` (data em `AAAA-MM-DD`).

Valores monetários aceitam de zero a 999999999999.99, com ponto decimal e até duas casas. O servidor registra o usuário e a data da movimentação. A atualização de etapa e o histórico ficam na mesma transação.

Para uma venda ganha, envie `{"status":"won","closing_value":1250.50}`. Para uma perda, envie `{"status":"lost","loss_reason":"Proposta recusada"}`, com motivo de até 2.000 caracteres. O servidor define a data de encerramento e preserva a estimativa e a última etapa. Uma oportunidade encerrada não admite nova movimentação nem novo encerramento.

## 4. Prova de conceito de importação

Somente Administrador e Gerente podem utilizar estas rotas.

| Método | Caminho | Parâmetros e retorno |
| --- | --- | --- |
| POST | `/imports/customers/preview` | **Body → form-data**, chave `file` do tipo **File**. Retorna 201 com `import_id`, `count` e `rows`. |
| POST | `/imports/customers/{import_id}/confirm` | Sem corpo. Somente o autor da prévia pode confirmar. Retorna `import_id` e `imported`. |

O arquivo `.csv` deve usar UTF-8, vírgula e o cabeçalho fixo abaixo. O limite é de 1 MiB e 100 contatos. Deixe o Postman definir o `Content-Type` do formulário.

```csv
name,type,email
Contato Fictício,person,contato.csv@example.test
Empresa Fictícia,company,empresa.csv@example.test
```

As três colunas são obrigatórias. A prévia remove espaços nas extremidades e converte os e-mails ASCII para minúsculas. Se a API detectar e-mails repetidos no arquivo ou já cadastrados na empresa, o lote inteiro será recusado. Os erros usam a posição do registro, contando o cabeçalho como 1.

A prévia válida guarda os dados normalizados no banco, sem criar clientes. Após a revisão, a confirmação verifica novamente as duplicidades e grava o lote em uma transação. Os contatos ficam com origem `CSV` e o usuário que confirmou como responsável. Se houver pendências, corrija o arquivo e envie outra prévia.

### Limitações atuais

As confirmações de importação da mesma empresa são processadas uma por vez. O cadastro por `POST /customers` não faz a mesma verificação de duplicidade. Como o banco permite e-mails repetidos entre contatos, um cadastro simultâneo à confirmação pode gerar registros duplicados. Evite cadastrar e importar o mesmo contato ao mesmo tempo.

A prova de conceito ainda não oferece mapeamento livre, mesclagem, processamento parcial, histórico pela API ou limpeza automática de prévias. Use apenas dados fictícios.

## 5. Respostas de erro

| HTTP | Situação |
| --- | --- |
| 401 | Credenciais recusadas, token ausente, expirado ou revogado. |
| 403 | Acesso indisponível para a conta, a empresa ou o perfil. |
| 404 | Recurso inexistente ou fora do contexto permitido. |
| 409 | Etapa repetida, oportunidade encerrada ou prévia já confirmada. |
| 422 | Campos inválidos, vínculo não permitido ou inconsistência no CSV. |
| 429 | Limite de requisições de login atingido. |
