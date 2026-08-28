<?php

namespace App\DAO;

use App\Model\Login;

final class LoginDAO extends DAO {

    public function autenticar(Login $model): ?Login {
        $sql = "SELECT * FROM user WHERE email=? AND password=md5(?)";
        $stmt = parent::$conexao->prepare($sql);
        $stmt->bindValue(1, $model->email);
        $stmt->bindValue(2, $model->password);
        $stmt->execute();

        $model = $stmt->fetchObject("App\Model\Login");

        return is_object($model) ? $model : null;
    }
}