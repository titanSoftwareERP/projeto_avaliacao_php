<?php
require_once __DIR__ . '/../models/User.php';

class CadastroUsuarioController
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
            $this->cadastrar();
        } else {
            $this->mostrarFormulario();
        }
    }

    private function mostrarFormulario(): void
    {
        require __DIR__ . '/../views/cadastro_usuario.php';
    }

    private function cadastrar(): void
    {
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if ($nome === '' || $email === '' || $senha === '') {
            $_SESSION['erro'] = 'Preencha todos os campos.';
            header('Location: cadastro_usuario.php');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['erro'] = 'Email inválido.';
            header('Location: cadastro_usuario.php');
            exit;
        }

        if (strlen($senha) < 6) {
            $_SESSION['erro'] = 'A senha deve ter no mínimo 6 caracteres.';
            header('Location: cadastro_usuario.php');
            exit;
        }

        try {
            //evitar cadastro com email duplicado
            if ($this->userModel->emailExiste($email)) {
                $_SESSION['erro'] = 'Este email já está cadastrado.';
                header('Location: cadastro_usuario.php');
                exit;
            }

            $sucesso = $this->userModel->criarUsuario($nome, $email, $senha);

            if (!$sucesso) {
                $_SESSION['erro'] = 'Não foi possível realizar o cadastro.';
                header('Location: cadastro_usuario.php');
                exit;
            }
        } catch (PDOException $e) {
            $_SESSION['erro'] = 'Ocorreu um erro ao cadastrar o usuário.';
            header('Location: cadastro_usuario.php');
            exit;
        }

        $_SESSION['sucesso'] = 'Usuário cadastrado com sucesso.';
        header('Location: login.php');
        exit;
    }
}