<?php

namespace App\DAO;

use App\Model\Usuario;

final class UsuarioDAO extends DAO
{
    public function __construct()
    {
        parent::__construct(); // chama o construtor da classe pai tbm
    }

    public function save(Usuario $model): Usuario
    {
        return ($model->id_user == null) ? $this->insert($model) : $this->update($model);
    }

    public function insert(Usuario $model): Usuario
    {

        $sql = "INSERT INTO user (name, email, password, ativo) VALUES (?, ?, ?, ?)";
        $stmt = parent::$conexao->prepare($sql);
        $stmt->bindValue(1, $model->name);
        $stmt->bindValue(2, $model->email);
        $stmt->bindValue(3, $model->password);
        $stmt->bindValue(4, $model->ativo);
        $stmt->execute();

        $model->id_user = parent::$conexao->lastInsertId();

        return $model;
    }

    public function update(Usuario $model): Usuario
    {
        $sql = "UPDATE user SET name = ?, email = ?, password = ?, ativo = ? WHERE id_user = ?";
        $stmt = parent::$conexao->prepare($sql);
        $stmt->bindValue(1, $model->name);
        $stmt->bindValue(2, $model->email);
        $stmt->bindValue(3, $model->password);
        $stmt->bindValue(4, $model->ativo);
        $stmt->bindValue(5, $model->id_user);
        $stmt->execute();

        return $model;
    }

    public function selectById(int $id_user): ?Usuario
    {
        $sql = "SELECT * FROM user WHERE id_user = ?";
        $stmt = parent::$conexao->prepare($sql);
        $stmt->bindValue(1, $id_user);
        $stmt->execute();

        return $stmt->fetchObject("App\Model\Usuario");
        
    }

    public function selectByEmail(string $email): ?Usuario
    {
        $sql = "SELECT * FROM user WHERE email = ?";
        $stmt = parent::$conexao->prepare($sql);
        $stmt->bindValue(1, $email);
        $stmt->execute();

        return $stmt->fetchObject("App\Model\Usuario") ?: null;
    }

    public function select(): array
    {
        $sql = "SELECT * FROM user";
        $stmt = parent::$conexao->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(DAO::FETCH_CLASS, "App\Model\Usuario");
    }

    public function delete(int $id_user): bool
    {
        $sql = "DELETE FROM user WHERE id_user = ?";
        $stmt = parent::$conexao->prepare($sql);
        $stmt->bindValue(1, $id_user);
        return $stmt->execute();
    }
}
