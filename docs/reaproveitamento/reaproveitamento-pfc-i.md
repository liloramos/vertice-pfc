# Reaproveitamento na base de dados — Vértice

**Data:** 23/12/2026

Com base na [análise inicial](analise-reaproveitamento.md), apresentamos os trechos dos modelos do [backend anterior](https://github.com/liloramos/Vertice/tree/99ba7d3f05f4970fa3f79194baaf5fa1ffc7794b/backend/app/Models) reaproveitados no Vértice e as adaptações ao DER 0.2.

| Origem | Destino | Adaptação |
| --- | --- | --- |
| [Company.php](https://github.com/liloramos/Vertice/blob/99ba7d3f05f4970fa3f79194baaf5fa1ffc7794b/backend/app/Models/Company.php) | [Company](../../backend/app/Models/Company.php) | Preservamos as relações `users()` e `customers()` do Eloquent. Os demais vínculos seguem o DER 0.2. |
| [Customer.php](https://github.com/liloramos/Vertice/blob/99ba7d3f05f4970fa3f79194baaf5fa1ffc7794b/backend/app/Models/Customer.php) | [Customer](../../backend/app/Models/Customer.php) | Mantivemos as relações `company()` e `conversations()`. No novo modelo, distinguimos contatos do tipo pessoa e empresa e incluímos responsável, origem e vínculos com o histórico comercial. |
| [User.php](https://github.com/liloramos/Vertice/blob/99ba7d3f05f4970fa3f79194baaf5fa1ffc7794b/backend/app/Models/User.php) | [User](../../backend/app/Models/User.php) | Adaptamos o vínculo com a empresa, a conversão de `is_active` para booleano e o armazenamento do hash da senha em `password_hash`. Representamos o perfil com o enum `UserRole`. |

Limitamos o reaproveitamento aos trechos indicados na tabela. A aplicação Laravel tem uma base independente, com migrations, chaves compostas, factories e seeder próprios. Não incluímos os módulos operacionais do restaurante, os mecanismos adicionais de autenticação, os dados ou as configurações privadas do sistema anterior.
