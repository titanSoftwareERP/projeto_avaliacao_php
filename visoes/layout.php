<?php
    
    $titulo = $titulo ?? APP_NOME;
    $conteudo = $conteudo ?? '';
    $usuarioAtual = usuarioLogado();
    $mensagemAtual = obterMensagem();
?>
    <!doctype html>
    <html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= escapar($titulo) ?></title>
        <link rel="stylesheet" href="assets/css/estilo.css">
    </head>
    <body>
        <?php if ($usuarioAtual): ?>
            <header class="cabecalho">
                <a class="marca" href="index.php?rota=dashboard">
                    JM <span>serviços</span>
                </a>
                <nav>
                    <span><?= escapar($usuarioAtual['name']) ?></span>
                    <a href="index.php?rota=logout">Sair</a>
                </nav>
            </header>
        <?php endif; ?>
        
        <main class="pagina<?= $usuarioAtual ? '' : ' pagina-login' ?>">
            <?php if ($mensagemAtual): ?>
                <div class="alerta alerta-<?= escapar($mensagemAtual['tipo']) ?>">
                    <?= escapar($mensagemAtual['texto']) ?>
                </div>
            <?php endif; ?>
            
            <?= $conteudo ?>
        </main>
        
        <script src="assets/js/app.js"></script>
    </body>
    </html>
