<?php
declare(strict_types=1);

class Usuario
{
    private PDO $banco;
    
    public function __construct(PDO $banco)
    {
        $this->banco = $banco;
    }
    
    public function buscarPorEmail(string $email): ?array
    {
        $consulta = $this->banco->prepare(
            'SELECT * FROM `user` WHERE email = :email AND ativo = 1 LIMIT 1'
        );
        $consulta->execute(['email' => $email]);
        
        return $consulta->fetch() ?: null;
    }
    
    public function criar(string $nome, string $email, string $senha): bool
    {
        $consulta = $this->banco->prepare(
            'INSERT INTO `user` (name, email, password, created_at, update_at, ativo)
             VALUES (:name, :email, :password, NOW(), NOW(), 1)'
        );
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        
        return $consulta->execute([
            'name' => $nome,
            'email' => $email,
            'password' => $senhaHash,
        ]);
    }
    
    public function listarAtivos(): array
    {
        $consulta = $this->banco->query(
            'SELECT id_user, name, email FROM `user` WHERE ativo = 1 ORDER BY name'
        );
        
        return $consulta->fetchAll();
    }
}
