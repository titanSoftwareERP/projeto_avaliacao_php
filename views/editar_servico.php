<?php

$erro = $_SESSION['erro'] ?? null;

if ($erro) {
    unset($_SESSION['erro']);
}

$precoFormatado = number_format(
    (float) $servico['price'],
    2,
    ',',
    ''
);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Serviço</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff;
            color: #1a1a1a;
        }

        .container {
            width: 100%;
            max-width: 620px;
            margin: 180px auto 0;
        }

        h1 {
            font-size: 36px;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 16px;
        }

        input {
            width: 100%;
            height: 55px;
            padding: 0 15px;
            font-size: 18px;
            border: 2px solid #222;
            border-radius: 4px;
        }

        button {
            background: #1d1d1d;
            color: #fff;
            border: 0;
            border-radius: 4px;
            padding: 15px 40px;
            font-size: 17px;
            cursor: pointer;
        }

        .erro {
            padding: 12px 15px;
            margin-bottom: 20px;
            background: #f8d7da;
            color: #842029;
            border-radius: 4px;
        }

        .voltar {
            display: inline-block;
            margin-left: 15px;
            color: #222;
        }

        @media (max-width: 700px) {
            .container {
                width: 90%;
                margin-top: 100px;
            }
        }
    </style>
</head>

<body>

    <main class="container">

        <h1>Editar Serviço</h1>

        <?php if ($erro): ?>
            <div class="erro">
                <?= htmlspecialchars($erro) ?>
            </div>
        <?php endif; ?>

        <form action="editar_servico.php" method="POST">

            <input
                type="hidden"
                name="id"
                value="<?= (int) $servico['id_service'] ?>"
            >

            <div class="form-group">
                <label for="descricao">Descrição</label>

                <input
                    type="text"
                    id="descricao"
                    name="descricao"
                    value="<?= htmlspecialchars($servico['description']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="preco">Preço</label>

                <input
                    type="text"
                    id="preco"
                    name="preco"
                    value="<?= htmlspecialchars($precoFormatado) ?>"
                    required
                >
            </div>

            <button type="submit">
                Salvar Alterações
            </button>

            <a class="voltar" href="dashboard.php">
                Cancelar
            </a>

        </form>

    </main>

</body>
</html>