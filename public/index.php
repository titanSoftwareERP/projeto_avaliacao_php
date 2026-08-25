<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../modelos/Usuario.php';
require_once __DIR__ . '/../modelos/Servico.php';
require_once __DIR__ . '/../controladores/Autenticacao.php';
require_once __DIR__ . '/../controladores/Servicos.php';

$banco = null;

try {
    // Monta as dependencias da aplicacao.
    $banco = conectarBanco();
    $modeloUsuarios = new Usuario($banco);
    $servicosModelo = new Servico($banco);
    $autenticacao = new Autenticacao($modeloUsuarios);
    $controleServicos = new Servicos($servicosModelo);
    $rota = $_GET['rota'] ?? (usuarioLogado() ? 'dashboard' : 'login');
    
    // Encerra a sessao atual.
    if ($rota === 'logout') {
        $autenticacao->logout();
    }
    
    // Processa as rotas enviadas por POST.
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrf();
        if (in_array($rota, ['servico-salvar', 'servico-excluir', 'servico-finalizar'], true)) {
            exigirLogin();
        }
        switch ($rota) {
            case 'login':
                $autenticacao->login();
                break;
            case 'cadastro':
                $autenticacao->cadastrar();
                break;
            case 'servico-salvar':
                $controleServicos->salvar();
                break;
            case 'servico-excluir':
                $controleServicos->excluir();
                break;
            case 'servico-finalizar':
                $controleServicos->finalizar();
                break;
            default:
                redirecionar('login');
        }
    }
    if (in_array($rota, ['dashboard', 'servico-novo', 'servico-editar'], true)) {
        exigirLogin();
    }
    
    // Carrega os dados do dashboard.
    if ($rota === 'dashboard') {
        $filtros = array_intersect_key(
            $_GET,
            array_flip(['dataInicial', 'dataFinal', 'descricao', 'status', 'usuario'])
        );
        $servicos = $servicosModelo->listar($filtros);
        $totalUsuario = $servicosModelo->totalDoUsuario((int) usuarioLogado()['id_user']);
        $pendentes = $servicosModelo->pendentesDoUsuario((int) usuarioLogado()['id_user']);
        $usuarios = $modeloUsuarios->listarAtivos();
        require __DIR__ . '/../visoes/dashboard.php';
    } elseif ($rota === 'cadastro') {
        require __DIR__ . '/../visoes/cadastro.php';
    } elseif ($rota === 'servico-novo') {
        require __DIR__ . '/../visoes/servico-formulario.php';
    } elseif ($rota === 'servico-editar') {
        $servico = $servicosModelo->buscar((int) ($_GET['id'] ?? 0));
        
        if (!$servico) {
            mensagem('erro', 'Serviço não encontrado.');
            redirecionar('dashboard');
        }
        
        require __DIR__ . '/../visoes/servico-formulario.php';
    } else {
        require __DIR__ . '/../visoes/login.php';
    }
} catch (Throwable $erro) {
    http_response_code(500);
    $mensagemErro = $erro instanceof PDOException
        ? 'Não foi possível conectar ao banco. Execute o script SQL e confira a configuração.'
        : 'Ocorreu um erro inesperado.';
    ?>
    <!doctype html>
    <html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <title>Erro</title>
        <link rel="stylesheet" href="assets/css/estilo.css">
    </head>
    <body>
        <main class="pagina pagina-login">
            <section class="cartao-login">
                <div class="marca marca-grande">JM <span>serviços</span></div>
                <h1>Não foi possível abrir o sistema</h1>
                <p><?= escapar($mensagemErro) ?></p>
            </section>
        </main>
    </body>
    </html>
    <?php
}
