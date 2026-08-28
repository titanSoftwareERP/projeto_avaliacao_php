<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Sistema de Controle de Serviços</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="dashboard-layout">
        <?php require BASE_DIR . '/App/View/Includes/sidebar.php'; ?>

        <main class="content">
            <h1>DASHBOARD</h1>
            <p class="data-atual"><?= date('d/m/Y') ?></p>

            <div class="highlight-columns">
                <div class="column">
                    <h2>Ultimos Serviços</h2>
                    <ul>
                        <?php foreach ($model->ultimos as $servico): ?>
                        <li><?= $servico->id_service ?> - <?= htmlspecialchars($servico->description) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="column">
                    <h2>Serviços Pendentes</h2>
                    <ul>
                        <?php foreach ($model->pendentes as $servico): ?>
                        <li><?= $servico->id_service ?> - <?= htmlspecialchars($servico->description) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="total-box">
                <span class="label">Valor total dos seus serviços prestados</span>
                <span class="value">R$ <?= number_format($model->total, 2, ',', '.') ?></span>
            </div>

            <!-- erro/sucesso vem da sessão -->
            <?php if (!empty($_SESSION['sucesso'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_SESSION['sucesso']) ?></div>
            <?php unset($_SESSION['sucesso']); endif; ?>

            <?php if (!empty($_SESSION['erros'])): ?>
            <div class="alert alert-error"><?= $_SESSION['erros'] ?></div>
            <?php unset($_SESSION['erros']); endif; ?>

            <form class="filter-bar" action="#" method="GET">
                <input type="text" name="servico" placeholder="Nome do serviço" value="<?= htmlspecialchars($_GET['servico'] ?? '') ?>">
                <input type="text" name="usuario" placeholder="Usuário" value="<?= htmlspecialchars($_GET['usuario'] ?? '') ?>">

                <select name="status">
                    <option value="">Status (todos)</option>
                    <option value="pendente" <?= ($_GET['status'] ?? '') === 'pendente' ? 'selected' : '' ?>>Pendente</option>
                    <option value="finalizado" <?= ($_GET['status'] ?? '') === 'finalizado' ? 'selected' : '' ?>>Finalizado</option>
                </select>

                <input type="date" name="data_inicio" value="<?= htmlspecialchars($_GET['data_inicio'] ?? '') ?>">
                <input type="date" name="data_fim" value="<?= htmlspecialchars($_GET['data_fim'] ?? '') ?>">

                <button type="submit" class="btn-filter">Filtrar</button>
            </form>

            <table class="service-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Descrição</th>
                        <th>Valor</th>
                        <th>Status</th>
                        <th>Usuário</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($model->rows as $servico): ?>
                    <tr>
                        <td><?= $servico->id_service ?></td>
                        <td><?= htmlspecialchars($servico->description) ?></td>
                        <td>R$ <?= number_format($servico->price, 2, ',', '.') ?></td>
                        <td><span class="status-badge status-<?= strtolower($servico->status) ?>"><?= $servico->status ?></span></td>
                        <td><?= htmlspecialchars($servico->nome_usuario) ?></td>
                        <td class="table-actions">
                            <!-- alterar/finalizar/excluir só aparece pro dono do serviço (por seguranca), tabela mostra de todo mundo  -->
                            <?php if ($servico->user_id_user == $_SESSION['user']->id_user): ?>
                            <form method="get" action="/servico/cadastro">
                                <input type="hidden" name="id" value="<?= $servico->id_service ?>">
                                <button type="submit">Alterar</button>
                            </form>
                            <?php endif; ?>

                            <?php if ($servico->status === 'Pendente' && $servico->user_id_user == $_SESSION['user']->id_user): ?>
                            <form method="post" action="/servico/finalizar" onsubmit="return confirm('Finalizar este serviço?')">
                                <input type="hidden" name="id" value="<?= $servico->id_service ?>">
                                <button type="submit" class="btn-finalizar">Finalizar</button>
                            </form>
                            <?php endif; ?>

                            <?php if ($servico->user_id_user == $_SESSION['user']->id_user): ?>
                            <form method="post" action="/servico/excluir" onsubmit="return confirm('Excluir este serviço?')">
                                <input type="hidden" name="id" value="<?= $servico->id_service ?>">
                                <button type="submit" class="btn-excluir">Excluir</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>