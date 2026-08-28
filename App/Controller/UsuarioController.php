<?php

namespace App\Controller;

use App\Model\Usuario;

final class UsuarioController extends Controller
{
    public static function cadastro(): void
    {
        if (parent::isPost()) {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $model = new Usuario();
            $model->name = $name;
            $model->email = $email;
            $model->ativo = '1';

            if ($name === '') {
                $model->setError('Preencha o nome');
            }

            if ($email === '') {
                $model->setError('Preencha o email');
            } elseif ($model->existeEmail($email)) {
                $model->setError('Este email já está cadastrado');
            }

            if ($password === '') {
                $model->setError('Preencha a senha');
            } elseif (strlen($password) < 6) {
                $model->setError('A senha deve ter no mínimo 6 caracteres');
            }

            if (!str_contains($model->getErrors(), '<li>')) {
                try {
                    // usei md5 so pq o limite do model do banco ta em 45 no pdf, bcrypt precisaria de um valor maior e é oq eu usaria
                    $model->password = md5($password);
                    $model->save();

                    $_SESSION['user'] = $model;
                    parent::redirect('/');
                } catch (\Exception $e) {
                    $model->setError('Ops, não foi possível cadastrar o usuário');
                }
            }

            include VIEWS . '/Login/cadastro.php';
            return;
        }

        $model = new Usuario();
        include VIEWS . '/Login/cadastro.php';
    }
}
