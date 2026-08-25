<?php
declare(strict_types=1);

class Autenticacao
{
    private Usuario $usuarios;
    
    public function __construct(Usuario $usuarios)
    {
        $this->usuarios = $usuarios;
    }
    
    public function login(): void
    {
        // Busca o usuario e valida a senha.
        $email = trim((string) ($_POST['email'] ?? ''));
        $senha = (string) ($_POST['senha'] ?? '');
        $usuario = $this->usuarios->buscarPorEmail($email);
        
        if (!$usuario || !password_verify($senha, $usuario['password'])) {
            mensagem('erro', 'Ops, Email ou Senha inválido');
            redirecionar('login');
        }
        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario;
        redirecionar('dashboard');
    }
    
    public function logout(): void
    {
        // Limpa os dados da sessao.
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?rota=login');
        exit;
    }
    
    public function cadastrar(): void
    {
        // Valida e cria um novo usuario.
        $nome = trim((string) ($_POST['nome'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $senha = (string) ($_POST['senha'] ?? '');
        
        if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 6) {
            mensagem('erro', 'Informe nome, e-mail válido e senha com pelo menos 6 caracteres.');
            redirecionar('cadastro');
        }
        
        if ($this->usuarios->buscarPorEmail($email)) {
            mensagem('erro', 'Este e-mail já está cadastrado.');
            redirecionar('cadastro');
        }
        try {
            $this->usuarios->criar($nome, $email, $senha);
            mensagem('sucesso', 'Usuário cadastrado com sucesso.');
        } catch (Throwable) {
            mensagem('erro', 'Não foi possível cadastrar o usuário.');
        }
        redirecionar('login');
    }
}
