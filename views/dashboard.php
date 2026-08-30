<?php

$nomeUsuario = $_SESSION['nome'] ?? 'Usuário';
$dataAtual = date('d/m/Y');

$ultimosServicos = $ultimosServicos ?? [];
$servicosPendentes = $servicosPendentes ?? [];
$servicos = $servicos ?? [];
$totalServicos = $totalServicos ?? 0;

$erro = $_SESSION['erro'] ?? null;
$sucesso = $_SESSION['sucesso'] ?? null;

unset($_SESSION['erro']);
unset($_SESSION['sucesso']);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #1d1d1d;
        }

        .sidebar {
            position: fixed;
            width: 240px;
            height: 100vh;
            background: #5b5b5b;
            color: #fff;
            padding: 45px 30px;
        }

        .sidebar p {
            margin: 0 0 15px;
            font-size: 18px;
        }

        .sidebar strong {
            display: block;
            margin-bottom: 70px;
            font-size: 20px;
        }

        .sidebar a {
            display: block;
            color: #fff;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .conteudo {
            margin-left: 240px;
            padding: 60px 90px;
        }

        h1 {
            font-size: 38px;
            margin: 0 0 50px;
        }

        h2 {
            font-size: 30px;
            margin-bottom: 25px;
        }

        .topo {
            display: flex;
            justify-content: space-between;
            gap: 80px;
            margin-bottom: 40px;
        }

        .bloco {
            flex: 1;
        }

        .lista-servicos {
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .lista-servicos li {
            margin-bottom: 18px;
            font-size: 17px;
        }

        .total {
            margin: 35px 0;
            padding: 20px;
            border: 2px solid #333;
            max-width: 380px;
        }

        .total span {
            display: block;
            font-size: 15px;
            margin-bottom: 8px;
        }

        .total strong {
            font-size: 26px;
        }

        .mensagem {
            padding: 12px 15px;
            margin-bottom: 25px;
            max-width: 700px;
        }

        .erro {
            background: #f8d7da;
            color: #842029;
        }

        .sucesso {
            background: #d1e7dd;
            color: #0f5132;
        }

        .filtros {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 40px 0;
        }

        .filtros input,
        .filtros select {
            height: 48px;
            padding: 0 12px;
            border: 2px solid #333;
            font-size: 16px;
            background: #fff;
        }

        .filtros input[type="text"] {
            width: 230px;
        }

        .filtros input[type="date"] {
            width: 180px;
        }

        .filtros select {
            width: 170px;
        }

        .filtros button,
        .filtros .btn-limpar {
            height: 48px;
            padding: 0 40px;
            border: 0;
            background: #5b5b5b;
            color: #fff;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            text-decoration: none;
        }

        .tabela-container {
            border: 2px solid #333;
            padding: 15px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 18px 12px;
            text-align: left;
        }

        th {
            font-size: 16px;
        }

        td {
            font-size: 15px;
        }

        .acoes {
            white-space: nowrap;
        }

        .acoes a {
            display: inline-block;
            padding: 7px 10px;
            margin-right: 5px;
            text-decoration: none;
            color: #fff;
            background: #555;
            font-size: 13px;
            border-radius: 3px;
        }

        .acoes .finalizar {
            background: #222;
        }

        .acoes .excluir {
            background: #777;
        }

        .vazio {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        .form-acao {
            display: inline;
        }

        .btn-acao {
            border: 0;
            padding: 7px 10px;
            margin-right: 5px;
            color: #fff;
            background: #555;
            font-size: 13px;
            border-radius: 3px;
            cursor: pointer;
        }

        .btn-acao.excluir {
            background: #777;
        }

        .btn-acao.finalizar {
            background: #222;
        }

        @media (max-width: 900px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .conteudo {
                margin-left: 0;
                padding: 40px 25px;
            }

            .topo {
                flex-direction: column;
                gap: 20px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <p>Logado como:</p>

        <strong>
            <?= htmlspecialchars($nomeUsuario) ?>
        </strong>

        <p>
            <?= $dataAtual ?>
        </p>

        <a href="cadastro_servico.php">
            Cadastrar Serviço
        </a>

        <a href="logout.php">
            Sair
        </a>

    </aside>

    <main class="conteudo">

        <h1>DASHBOARD</h1>

        <?php if ($erro): ?>
            <div class="mensagem erro">
                <?= htmlspecialchars($erro) ?>
            </div>
        <?php endif; ?>

        <?php if ($sucesso): ?>
            <div class="mensagem sucesso">
                <?= htmlspecialchars($sucesso) ?>
            </div>
        <?php endif; ?>

        <section class="topo">

            <div class="bloco">

                <h2>Últimos Serviços</h2>

                <ul class="lista-servicos">

                    <?php if (empty($ultimosServicos)): ?>

                        <li>Nenhum serviço encontrado.</li>

                    <?php else: ?>

                        <?php foreach ($ultimosServicos as $servico): ?>

                            <li>
                                <?= (int) $servico['id_service'] ?>
                                -
                                <?= htmlspecialchars($servico['description']) ?>
                            </li>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </ul>

            </div>

            <div class="bloco">

                <h2>Serviços Pendentes</h2>

                <ul class="lista-servicos">

                    <?php if (empty($servicosPendentes)): ?>

                        <li>Nenhum serviço pendente.</li>

                    <?php else: ?>

                        <?php foreach ($servicosPendentes as $servico): ?>

                            <li>
                                <?= (int) $servico['id_service'] ?>
                                -
                                <?= htmlspecialchars($servico['description']) ?>
                            </li>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </ul>

            </div>

        </section>

        <div class="total">

            <span>Valor total dos seus serviços</span>

            <strong>
                R$ <?= number_format((float) $totalServicos, 2, ',', '.') ?>
            </strong>

        </div>

        <form class="filtros" method="GET" action="dashboard.php">

            <input type="text" name="descricao" placeholder="Nome do serviço"
                value="<?= htmlspecialchars($_GET['descricao'] ?? '') ?>">

            <select name="status">

                <option value="">Todos os status</option>

                <option value="pendente" <?= ($_GET['status'] ?? '') === 'pendente' ? 'selected' : '' ?>>
                    Pendente
                </option>

                <option value="finalizado" <?= ($_GET['status'] ?? '') === 'finalizado' ? 'selected' : '' ?>>
                    Finalizado
                </option>

            </select>

            <input type="text" name="usuario" placeholder="Usuário"
                value="<?= htmlspecialchars($_GET['usuario'] ?? '') ?>">

            <input type="date" name="data_inicio" value="<?= htmlspecialchars($_GET['data_inicio'] ?? '') ?>">

            <input type="date" name="data_fim" value="<?= htmlspecialchars($_GET['data_fim'] ?? '') ?>">

            <button type="submit">
                Filtrar
            </button>

            <a href="dashboard.php" class="btn-limpar">
                Limpar
            </a>
        </form>

        <div class="tabela-container">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>DESCRIÇÃO</th>
                        <th>VALOR</th>
                        <th>STATUS</th>
                        <th>USUÁRIO</th>
                        <th>AÇÕES</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($servicos)): ?>

                        <tr>
                            <td colspan="6" class="vazio">
                                Nenhum serviço encontrado.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($servicos as $servico): ?>

                            <tr>

                                <td>
                                    <?= (int) $servico['id_service'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($servico['description']) ?>
                                </td>

                                <td>
                                    R$ <?= number_format((float) $servico['price'], 2, ',', '.') ?>
                                </td>

                                <td>
                                    <?= $servico['finished_at'] ? 'FINALIZADO' : 'PENDENTE' ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($servico['user_name'] ?? '') ?>
                                </td>

                                <td class="acoes">

                                    <a href="editar_servico.php?id=<?= (int) $servico['id_service'] ?>">
                                        Alterar
                                    </a>

                                    <form action="excluir_servico.php" method="POST" class="form-acao"
                                        onsubmit="return confirm('Deseja realmente excluir este serviço?');">
                                        <input type="hidden" name="id" value="<?= (int) $servico['id_service'] ?>">

                                        <button type="submit" class="btn-acao excluir">
                                            Excluir
                                        </button>
                                    </form>

                                    <?php if (empty($servico['finished_at'])): ?>

                                        <form action="finalizar_servico.php" method="POST" class="form-acao">
                                            <input type="hidden" name="id" value="<?= (int) $servico['id_service'] ?>">

                                            <button type="submit" class="btn-acao finalizar">
                                                Finalizar
                                            </button>
                                        </form>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </main>

</body>

</html>