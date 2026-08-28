<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title><?= $model->id_service ? 'Alterar' : 'Novo' ?> Serviço - Sistema de Controle de Serviços</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body>
    <main class="form-page">
        <div class="form-card">
            <h1><?= $model->id_service ? 'Alterar Serviço' : 'Novo Serviço' ?></h1>

            <form method="post" action="/servico/cadastro">
                <input type="hidden" name="id_service" value="<?= $model->id_service ?>">

                <div class="form-group">
                    <input
                        type="text"
                        name="description"
                        class="form-control"
                        placeholder="descrição do serviço"
                        value="<?= htmlspecialchars($model->description ?? '') ?>"
                        required
                        autofocus>
                </div>

                <div class="form-group">
                    <input
                        type="number"
                        step="0.01"
                        name="price"
                        class="form-control"
                        placeholder="valor"
                        value="<?= htmlspecialchars($model->price ?? '') ?>"
                        required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    <a href="/">Cancelar</a>
                </div>
            </form>
        </div>
    </main>
</body>

</html>
