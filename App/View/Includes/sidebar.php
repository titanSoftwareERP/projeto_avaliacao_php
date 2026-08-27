<aside class="sidebar">
    <p class="sidebar-label">Logado como:</p>
    <p class="sidebar-username"> <?php echo $_SESSION['user']->name; ?></p>

    <a class="sidebar-link" href=" /servico/cadastro">Cadastrar Serviço</a>

    <a class="sidebar-link logout" href="/logout">Sair</a>
</aside>