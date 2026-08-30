<?php

$erro = $_SESSION['erro'] ?? null;

if ($erro) {
    unset($_SESSION['erro']);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastrar Usuário</title>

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
            font-size: 38px;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 28px;
        }

        input {
            width: 100%;
            height: 58px;
            padding: 0 16px;
            font-size: 22px;
            border: 2px solid #222;
            border-radius: 4px;
            outline: none;
        }

        input::placeholder {
            color: #aaa;
        }

        input:focus {
            border-color: #000;
        }

        button {
            background: #1d1d1d;
            color: #fff;
            border: 0;
            border-radius: 4px;
            padding: 17px 48px;
            font-size: 18px;
            cursor: pointer;
        }

        button:hover {
            background: #000;
        }

        .erro {
            padding: 12px 15px;
            margin-bottom: 20px;
            background: #f8d7da;
            color: #842029;
            border-radius: 4px;
        }

        .login {
            margin-top: 25px;
            font-size: 15px;
        }

        .login a {
            color: #1a1a1a;
        }

        @media (max-width: 700px) {
            .container {
                width: 90%;
                margin-top: 120px;
            }

            h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    <main class="container">

        <h1>Cadastrar Novo Usuário</h1>

        <?php if ($erro): ?>
            <div class="erro">
                <?= htmlspecialchars($erro) ?>
            </div>
        <?php endif; ?>

        <form action="cadastro_usuario.php" method="POST">

            <div class="form-group">
                <input
                    type="text"
                    name="nome"
                    placeholder="Nome"
                    required
                >
            </div>

            <div class="form-group">
                <input
                    type="email"
                    name="email"
                    placeholder="email@email.com"
                    required
                >
            </div>

            <div class="form-group">
                <input
                    type="password"
                    name="senha"
                    placeholder="Senha"
                    minlength="6"
                    required
                >
            </div>

            <button type="submit">
                Cadastrar
            </button>

        </form>

        <div class="login">
            Já possui cadastro?
            <a href="login.php">Entrar</a>
        </div>

    </main>

</body>
</html>