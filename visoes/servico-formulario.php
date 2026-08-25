<?php
    
    $servico = $servico ?? [];
    $editando = !empty($servico);
    ob_start();
?>
    
    <section class="cartao-formulario cartao-servico">
        <a class="voltar" href="index.php?rota=dashboard">← Voltar para dashboard</a>
        
        <p class="eyebrow">
            <?= $editando ? 'Editar registro' : 'Novo registro' ?>
        </p>
        
        <h1><?= $editando ? 'Alterar serviço' : 'Adicionar serviço' ?></h1>
        <p class="subtitulo">Preencha os dados obrigatórios abaixo.</p>
        
        <form method="post" action="index.php?rota=servico-salvar">
            <input type="hidden" name="csrf" value="<?= escapar(tokenCsrf()) ?>">
            
            <?php if ($editando): ?>
                <input type="hidden" name="id" value="<?= (int) $servico['id_service'] ?>">
            <?php endif; ?>
            
            <label>
                Descrição do serviço
                <input
                    type="text"
                    name="descricao"
                    maxlength="45"
                    value="<?= escapar($servico['description'] ?? '') ?>"
                    required
                >
            </label>
            
            <label>
                Valor do serviço
                <input
                    type="number"
                    name="valor"
                    min="0.01"
                    step="0.01"
                    value="<?= !empty($servico) ? number_format((float) $servico['price'], 2, '.', '') : '' ?>"
                    required
                >
            </label>
            
            <button class="botao botao-principal" type="submit">
                <?= $editando ? 'Salvar alterações' : 'Cadastrar serviço' ?>
            </button>
        </form>
    </section>

<?php
    $conteudo = ob_get_clean();
    $titulo = $editando ? 'Alterar serviço' : 'Novo serviço';
    include __DIR__ . '/layout.php';
?>
