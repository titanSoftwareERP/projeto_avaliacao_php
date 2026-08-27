# Sistema de Controle de Serviços

Sistema de ordem de serviços da JM Informática: login, dashboard com filtros, cadastro/alteração/exclusão de serviços e finalização com cálculo de comissão.

PHP puro (sem framework), MySQL/PDO e JavaScript, rodando via Docker.

## Como rodar

1. Copie o `.env.example` para `.env` e preencha os dados do banco:

```
cp .env.example .env
```

2. Copie o `config.php.example` para `config.php` e coloque os **mesmos dados** do `.env` (host, porta, usuário, senha e nome do banco):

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

3. Suba os containers:

```
docker compose up -d --build
```

4. Acesse [http://localhost:8080](http://localhost:8080).
