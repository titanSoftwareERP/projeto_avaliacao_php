<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Controle de Serviços</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>
    <main class="form-page">
        <div class="form-card">
            <h1>Sistema de Controle de Serviços</h1>

            <?php if (!empty($erro)) : ?>
            <div class="alert alert-error">
                <?= $erro; ?>
            </div>
            <?php endif; ?>

            <form action="/login" method="POST">
                <div class="form-group">
                    <input
                        type="email"
                        name="email"
                        value="<?= $model->email ?? ''; ?>"
                        class="form-control"
                        placeholder="email@email.com"
                        required
                        autofocus>
                </div>

                <div class="form-group">
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="****************"
                        required>
                </div>

                <div class="form-group form-check">
                    <label class="checkbox-label">
                        <input type="checkbox" name="lembrar" value="1">
                        Lembrar meu usuário
                    </label>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Entrar</button>
                    <a href="/cadastro">Cadastrar usuário</a>
                </div>
            </form>
        </div>
    </main>
</body>

</html>