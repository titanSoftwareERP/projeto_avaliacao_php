<?php

namespace App\Controller;

use App\Model\Login;

final class LoginController extends Controller
{

    public static function login(): void
    {
        $erro = "";
        $model = new Login();

        if (parent::isPost()) {

            $dadosLogin = new Login();
            $dadosLogin->email = $_POST['email'] ?? '';
            $dadosLogin->password = $_POST['password'] ?? '';

            $usuarioAutenticado = $dadosLogin->logar();

            if ($usuarioAutenticado !== null) {
                $_SESSION['user'] = $usuarioAutenticado;

                // "lembrar" só guarda o email num cookie de 30 dias
                if (isset($_POST['lembrar'])) {
                    setcookie(
                        name: 'sistema-controle-servicos-titan',
                        value: $usuarioAutenticado->email,
                        expires_or_options: time() + 60 * 60 * 24 * 30
                    );
                }

                parent::redirect('/');
            } else {
                $erro = "Ops, Email ou Senha inválido";
            }
        }

        if (isset($_COOKIE['sistema-controle-servicos-titan'])) {
            $model->email = $_COOKIE['sistema-controle-servicos-titan'];
        }

        include VIEWS . '/Login/login.php';
    }

    public static function logout(): void
    {
        session_destroy();
        parent::redirect('/login');
    }
}
