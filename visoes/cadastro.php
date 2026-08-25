<?php
    ob_start();
?>
    
    <section class="cartao-formulario cartao-central">
        <a class="voltar" href="index.php?rota=login">← Voltar para login</a>
        
        <p class="eyebrow">Novo acesso</p>
        <h1>Cadastrar usuário</h1>
        
        <form method="post" action="index.php?rota=cadastro">
            <input type="hidden" name="csrf" value="<?= escapar(tokenCsrf()) ?>">
            
            <label>
                Nome
                <input type="text" name="nome" maxlength="150" required>
            </label>
            
            <label>
                E-mail
                <input type="email" name="email" maxlength="100" required>
            </label>
            
            <label>
                Senha
                <input type="password" name="senha" minlength="6" required>
            </label>
            
            <button class="botao botao-principal" type="submit">Cadastrar</button>
        </form>
    </section>

<?php
    $conteudo = ob_get_clean();
    $titulo = 'Cadastro de usuário';
    include __DIR__ . '/layout.php';
?>
