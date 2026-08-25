<?php
    
    ob_start();
?>
    
    <section class="cartao-login">
        <div class="marca marca-grande">
            JM <span>serviços</span>
        </div>
        
        <h1>Controle de serviços</h1>
        <p class="subtitulo">Entre para acompanhar os serviços prestados.</p>
        
        <form method="post" action="index.php?rota=login">
            <input type="hidden" name="csrf" value="<?= escapar(tokenCsrf()) ?>">
            
            <label>
                E-mail
                <input type="email" name="email" placeholder="email@email.com" required autofocus>
            </label>
            
            <label>
                Senha
                <input type="password" name="senha" placeholder="Sua senha" required>
            </label>
            
            <button class="botao botao-principal" type="submit">Entrar</button>
        </form>
        
        <a class="link-destaque" href="index.php?rota=cadastro">Cadastrar usuário</a>
    </section>

<?php
    $conteudo = ob_get_clean();
    $titulo = 'Login';
    include __DIR__ . '/layout.php';
?>
