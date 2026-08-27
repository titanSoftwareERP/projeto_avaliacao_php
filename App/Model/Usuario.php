<?php
namespace App\Model;

use App\DAO\UsuarioDAO;

final class Usuario extends Model {
    public ?int $id_user = null;
    public ?string $name = null;
    public ?string $email = null;
    public ?string $password = null;
    public ?string $ativo = null;
    public ?string $created_at = null;
    public ?string $update_at = null;

    function save(): Usuario {
        return (new UsuarioDAO())->save($this);
    }

    function getById(int $id_user): ?Usuario {
        return (new UsuarioDAO())->selectById($id_user);
    }

    function existeEmail(string $email): bool {
        return (new UsuarioDAO())->selectByEmail($email) !== null;
    }

    function getAll(): array {
        $this->rows = (new UsuarioDAO())->select();
        return $this->rows;
    }

    function delete(int $id_user): bool {
        return (new UsuarioDAO())->delete($id_user);
    }
}
