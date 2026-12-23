# Backend — Vértice

Aplicação Laravel independente para o PFC I. O monólito usa Eloquent, PostgreSQL e Laravel Sanctum. Os [modelos](app/Models) correspondem ao [DER 0.2](../docs/modelagem/der-v0.2.drawio). O [guia da API](api.md) reúne as rotas e os parâmetros para uso no Postman.

## 1. Execução no ambiente já preparado

A instância deste computador fica em `backend/.postgres/data`. O banco já recebeu as migrations e a carga fictícia. Na raiz do repositório, use o PowerShell para iniciar a instância e a aplicação.

```powershell
Set-Location backend
$pg = 'C:\Program Files\PostgreSQL\18\bin'
& "$pg\pg_ctl.exe" -D .postgres/data -l .postgres/postgres.log -w start
php artisan serve --host=127.0.0.1 --port=8000
```

A rota pública `GET http://127.0.0.1:8000/api/health` informa se a aplicação atende requisições, sem consultar o banco. Para usar as rotas comerciais, defina uma senha local conforme a seção 3 e use o [guia da API](api.md).

Para consultar o PostgreSQL, abra outro terminal em `backend`. Informe a senha da conexão local quando solicitado.

```powershell
$pg = 'C:\Program Files\PostgreSQL\18\bin'
& "$pg\psql.exe" -X -h 127.0.0.1 -p 55432 -U vertice_pfc -d vertice_pfc_local -W
```

Saia do `psql` com `\q` e encerre o servidor PHP com `Ctrl+C`. No terminal que iniciou a instância, execute o comando abaixo.

```powershell
& "$pg\pg_ctl.exe" -D .postgres/data -m smart -w stop
```

## 2. Instalação em outro computador

Use PHP 8.3 ou superior compatível com o `composer.lock`, extensão `pdo_pgsql`, Composer 2 e PostgreSQL. Os exemplos usam PowerShell e PostgreSQL 18. Ajuste o caminho dos executáveis conforme a instalação.

### Dependências

Em uma cópia nova do repositório, execute os comandos abaixo. Preserve o `.env` de instalações já configuradas.

```powershell
Set-Location backend
composer install
composer check-platform-reqs
Copy-Item .env.example .env
php artisan key:generate
```

### Instância exclusiva do PFC

Use um diretório novo e a porta local livre `55432`. Se a porta estiver ocupada, interrompa a configuração e escolha uma porta livre para a nova instância, ajustando também o `.env` e os comandos de conexão. Não reutilize o banco ou o diretório de dados de outra aplicação.

```powershell
$pg = 'C:\Program Files\PostgreSQL\18\bin'
New-Item -ItemType Directory -Path .postgres
& "$pg\initdb.exe" -D .postgres/data -U vertice_local_admin -W --auth=scram-sha-256 --encoding=UTF8 --locale=C
Add-Content .postgres/data/postgresql.conf -Encoding Ascii -Value @(
    "listen_addresses = '127.0.0.1'",
    "port = 55432",
    "cluster_name = 'vertice_pfc_local'"
)
& "$pg\pg_ctl.exe" -D .postgres/data -l .postgres/postgres.log -w start
```

O `initdb` solicita a senha administrativa da nova instância. Prossiga apenas se a inicialização terminar com sucesso. Conecte-se ao banco administrativo dessa instância local.

```powershell
& "$pg\psql.exe" -X -h 127.0.0.1 -p 55432 -U vertice_local_admin -d postgres -W
```

Confira o diretório retornado pelo primeiro comando. Ele deve corresponder ao diretório `backend/.postgres/data` criado acima. Depois, crie o usuário da aplicação com senha própria e o banco local.

```sql
SHOW data_directory;
CREATE ROLE vertice_pfc LOGIN NOSUPERUSER NOCREATEDB NOCREATEROLE;
\password vertice_pfc
CREATE DATABASE vertice_pfc_local OWNER vertice_pfc;
\q
```

Em `.env`, preencha `DB_PASSWORD` com a senha do usuário da aplicação. Confira o host `127.0.0.1`, a porta `55432` e o banco `vertice_pfc_local`. Variáveis `DB_*` do terminal podem ter precedência sobre o arquivo. Mantenha `.env`, `.postgres/` e os logs locais fora de publicações e cópias compartilhadas.

### Estrutura e carga inicial

```powershell
php artisan migrate
php artisan migrate:status
php artisan db:seed
php artisan serve --host=127.0.0.1 --port=8000
```

O [seeder](database/seeders/DatabaseSeeder.php) usa as [factories](database/factories) e depende do Faker instalado em desenvolvimento. A carga é restrita ao ambiente `local` e ao banco `vertice_pfc_local`. Se já houver empresas, a carga é ignorada.

## 3. Dados disponíveis

Cada empresa fictícia, Alfa e Beta, recebe um usuário de cada perfil, um contato pessoa, um contato empresa, quatro etapas do funil e uma oportunidade em andamento. Os endereços usam o domínio reservado `example.test`. As senhas dos usuários são aleatórias e armazenadas como hash.

| Perfil | Alfa | Beta |
| --- | --- | --- |
| Administrador | `admin.alfa@example.test` | `admin.beta@example.test` |
| Gerente | `manager.alfa@example.test` | `manager.beta@example.test` |
| Operador | `operator.alfa@example.test` | `operator.beta@example.test` |

Com a instância iniciada, abra um terminal interativo em `backend` e execute o comando para a conta desejada.

```powershell
php artisan demo:password admin.alfa@example.test
```

Digite e confirme uma senha exclusiva para a demonstração, entre 12 e 72 bytes. A entrada é oculta. Repita apenas para as contas que for utilizar. O comando exige `APP_ENV=local`, conexão em `127.0.0.1`, banco `vertice_pfc_local` e correspondência entre e-mail, perfil e empresa fictícia. A troca revoga os tokens anteriores dessa conta.

As consultas diretas com o usuário do PostgreSQL permitem inspecionar ambas as empresas. O isolamento de leitura da API é aplicado pelo backend. As chaves compostas restringem associações entre registros.

## 4. Referências

- [Modelagem e histórico do DER](../docs/modelagem/README.md)
- [Reaproveitamento do projeto anterior](../docs/reaproveitamento/reaproveitamento-pfc-i.md)
- [Assistência do Codex e verificações técnicas](../docs/assistencia-codex-pfc-i.md)
