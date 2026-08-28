<?php

namespace App\Model;

use App\DAO\LoginDAO;

final class Login
{
    public ?int $id_user = null;
    public ?string $name = null;
    public ?string $email = null;
    public ?string $password = null;
    public ?string $created_at = null;
    public ?string $update_at = null;
    public ?string $ativo = null;

    public function logar(): ?Login {
        return (new LoginDAO())->autenticar($this);
    }
}
