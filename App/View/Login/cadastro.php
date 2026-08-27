<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário - Sistema de Controle de Serviços</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>
    <main class="form-page">
        <div class="form-card">
            <h1>Cadastrar Novo Usuário</h1>

                <?php if (str_contains($model->getErrors(), '<li>')): ?>
                <div class="alert alert-error"><?= $model->getErrors() ?></div>
                <?php endif; ?>
            <form method="post" action="/cadastro">
                <div class="form-group">
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="nome completo"
                        value="<?= htmlspecialchars($model->name ?? '') ?>"
                        required
                        autofocus>
                </div>

                <div class="form-group">
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="email@email.com"
                        value="<?= htmlspecialchars($model->email ?? '') ?>"
                        required>
                </div>

                <div class="form-group">
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="****************"
                        required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Cadastrar</button>
                    <a href="/login">Já tenho conta</a>
                </div>
            </form>
        </div>
    </main>
</body>

</html>