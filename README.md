# Sistema de Controle de Serviços

## Como rodar

1. Copiar o `.env.example` para `.env` e preencha os dados do banco:

```
cp .env.example .env
```

2. Copar o `config.php.example` para `config.php` e coloque os **mesmos dados** do `.env` (host, porta, usuário, senha e nome do banco):

```
cp config.php.example config.php
```

```php
$_ENV['db']['host'] = 'host.docker.internal';
$_ENV['db']['port'] = '3306';
$_ENV['db']['user'] = 'seu_usuario';
$_ENV['db']['password'] = 'sua_senha';
$_ENV['db']['database'] = 'seu_banco';
```

3. Subir os containers caso forem testar com docker:

```
docker compose up -d --build
```

4. As sqls das tabelas se encontram em `/sqls`.

Se for usar docker, as tabelas já sobem sozinhas na primeira vez que o container do mysql for criado, por causa do `sqls/init.sql`. Se não for usar docker, é só importar os arquivos `sqls/user.sql` e `sqls/service.sql` manualmente no seu banco. eh por isso que tem as 3 sqls.
