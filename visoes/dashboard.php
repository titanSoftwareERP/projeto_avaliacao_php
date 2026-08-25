<?php
    
    ob_start();
    $usuario = usuarioLogado() ?? [];
    $totalUsuario = $totalUsuario ?? 0;
    $pendentes = $pendentes ?? [];
    $servicos = $servicos ?? [];
    $filtros = $filtros ?? [];
    $usuarios = $usuarios ?? [];
?>
    
    <section class="intro">
        <div>
            <p class="eyebrow">Painel geral · <?= date('d/m/Y') ?></p>
            <h1>Olá, <?= escapar($usuario['name']) ?>.</h1>
            <p class="subtitulo">Acompanhe o andamento dos serviços da equipe.</p>
        </div>
        <a class="botao botao-principal" href="index.php?rota=servico-novo">+ Novo serviço</a>
    </section>
    
    <section class="resumos">
        <article>
            <span class="numero">01</span>
            <p>Valor total dos seus serviços</p>
            <strong>R$ <?= number_format($totalUsuario, 2, ',', '.') ?></strong>
        </article>
        <article>
            <span class="numero">02</span>
            <p>Serviços pendentes</p>
            <strong><?= count($pendentes) ?></strong>
        </article>
        <article>
            <span class="numero">03</span>
            <p>Última atualização</p>
            <strong><?= date('H:i') ?></strong>
        </article>
    </section>
    
    <section class="pendentes">
        <div>
            <p class="eyebrow">Atenção</p>
            <h2>Últimos pendentes</h2>
        </div>
        <?php if (!$pendentes): ?>
            <p class="vazio">Nenhum serviço pendente.</p>
        <?php else: ?>
            <div class="lista-pendentes">
                <?php foreach ($pendentes as $pendente): ?>
                    <div>
                        <span><?= escapar($pendente['description']) ?></span>
                        <strong>R$ <?= number_format((float) $pendente['price'], 2, ',', '.') ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
    
    <section class="tabela-secao">
        <div class="secao-cabecalho">
            <div>
                <p class="eyebrow">Registros</p>
                <h2>Todos os serviços</h2>
            </div>
            <span class="contador"><?= count($servicos) ?> resultado(s)</span>
        </div>
        
        <form class="filtros" method="get">
            <input type="hidden" name="rota" value="dashboard">
            <label>
                De
                <input type="date" name="dataInicial" value="<?= escapar($filtros['dataInicial'] ?? '') ?>">
            </label>
            <label>
                Até
                <input type="date" name="dataFinal" value="<?= escapar($filtros['dataFinal'] ?? '') ?>">
            </label>
            <label>
                Descrição
                <input
                    type="search"
                    name="descricao"
                    placeholder="Buscar serviço"
                    value="<?= escapar($filtros['descricao'] ?? '') ?>"
                >
            </label>
            <label>
                Status
                <select name="status">
                    <option value="">Todos</option>
                    <option value="pendente" <?= ($filtros['status'] ?? '') === 'pendente' ? 'selected' : '' ?>>Pendente</option>
                    <option value="finalizado" <?= ($filtros['status'] ?? '') === 'finalizado' ? 'selected' : '' ?>>Finalizado</option>
                </select>
            </label>
            <label>
                Usuário
                <select name="usuario">
                    <option value="">Todos</option>
                    <?php foreach ($usuarios as $item): ?>
                        <option
                            value="<?= (int) $item['id_user'] ?>"
                            <?= (string) ($filtros['usuario'] ?? '') === (string) $item['id_user'] ? 'selected' : '' ?>
                        >
                            <?= escapar($item['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button class="botao botao-filtro" type="submit">Filtrar</button>
            <a class="limpar" href="index.php?rota=dashboard">Limpar</a>
        </form>
        
        <div class="tabela-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Descrição</th>
                        <th>Status</th>
                        <th>Valor</th>
                        <th>Usuário</th>
                        <th>Data</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$servicos): ?>
                        <tr>
                            <td colspan="7" class="vazio">Nenhum serviço encontrado.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($servicos as $servico): ?>
                        <tr>
                            <td class="id">#<?= (int) $servico['id_service'] ?></td>
                            <td><?= escapar($servico['description']) ?></td>
                            <td>
                                <span class="status status-<?= $servico['finished_at'] ? 'finalizado' : 'pendente' ?>">
                                    <?= $servico['finished_at'] ? 'Finalizado' : 'Pendente' ?>
                                </span>
                            </td>
                            <td>R$ <?= number_format((float) $servico['price'], 2, ',', '.') ?></td>
                            <td><?= escapar($servico['usuario_nome']) ?></td>
                            <td><?= date('d/m/Y', strtotime($servico['created_at'])) ?></td>
                            <td class="acoes">
                                <a href="index.php?rota=servico-editar&id=<?= (int) $servico['id_service'] ?>">Alterar</a>
                                <?php if (!$servico['finished_at']): ?>
                                    <form method="post" action="index.php?rota=servico-finalizar">
                                        <input type="hidden" name="csrf" value="<?= escapar(tokenCsrf()) ?>">
                                        <input type="hidden" name="id" value="<?= (int) $servico['id_service'] ?>">
                                        <button type="submit">Finalizar</button>
                                    </form>
                                <?php endif; ?>
                                <form method="post" action="index.php?rota=servico-excluir" data-confirmar="Excluir este serviço?">
                                    <input type="hidden" name="csrf" value="<?= escapar(tokenCsrf()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $servico['id_service'] ?>">
                                    <button type="submit" class="perigo">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

<?php
    $conteudo = ob_get_clean();
    $titulo = 'Dashboard';
    include __DIR__ . '/layout.php';
?>
