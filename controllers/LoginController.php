<?php
require_once __DIR__ . '/../models/User.php';

class LoginController
{

    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function handle(): void
    {
        // se for POST, chama o método, se for get, chama a view
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->logar();
        } else {
            $this->mostrarFormulario();
        }
    }

    private function mostrarFormulario(): void
    {
        require __DIR__ . '/../views/login.php';
    }

    private function logar(): void
    {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if ($email === '' || $senha === '') {
            $_SESSION['erro'] = 'Ops, Email ou Senha inválido';
            header('Location: login.php');
            exit;
        }

        $usuario = $this->userModel->buscarPorEmail($email);

        if (!$usuario || !password_verify($senha, $usuario['password']) || $usuario['ativo'] === 0) {
            $_SESSION['erro'] = 'Ops, Email ou Senha inválido';
            header('Location: login.php');
            exit;
        }

        //mantém somente os dados necessários do usuário na sessão
        $_SESSION['id_user'] = $usuario['id_user'];
        $_SESSION['nome'] = $usuario['name'];
        header('Location: dashboard.php');
        exit;
    }
}