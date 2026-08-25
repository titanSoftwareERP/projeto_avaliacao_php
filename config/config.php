<?php
declare(strict_types=1);

const APP_NOME = 'Sistema de Controle de Serviços';
const DB_HOST = '127.0.0.1';
const DB_NOME = 'jm_informatica';
const DB_USUARIO = 'root';
const DB_SENHA = '';

date_default_timezone_set('America/Sao_Paulo');

// Inicia a sessao da aplicacao.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Abre uma conexao PDO com o banco.
function conectarBanco(): PDO
{
    static $conexao;
    
    if ($conexao instanceof PDO) {
        return $conexao;
    }
    
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NOME . ';charset=utf8mb4';
    $conexao = new PDO($dsn, DB_USUARIO, DB_SENHA, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    
    return $conexao;
}

function escapar(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

// Redireciona para uma rota da aplicacao.
function redirecionar(string $rota): void
{
    header('Location: index.php?rota=' . urlencode($rota));
    exit;
}

function mensagem(string $tipo, string $texto): void
{
    $_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];
}

// Retorna e remove a mensagem salva na sessao.
function obterMensagem(): ?array
{
    $mensagem = $_SESSION['mensagem'] ?? null;
    unset($_SESSION['mensagem']);
    return $mensagem;
}

function usuarioLogado(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

// Bloqueia acesso sem usuario logado.
function exigirLogin(): void
{
    if (!usuarioLogado()) {
        mensagem('erro', 'Faça login para continuar.');
        redirecionar('login');
    }
}

function tokenCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

// Valida o token enviado pelo formulario.
function validarCsrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Token de segurança inválido.');
    }
}
