<?php

namespace App\Model;

abstract class Model
{
    public array $rows = [];

    private array $errors = [];
    private ?string $success = null; // msg de sucesso, só uma por vez (n precisa de lista igual erro)

    final public function setError(string $msg): void
    {
        $this->errors[] = $msg;
    }

    final public function getErrors(): string
    {
        $msg = "<ul>";
        foreach ($this->errors as $error) {
            $msg .= "<li>" . htmlspecialchars($error) . "</li>";
        }
        $msg .= "</ul>";


        return $msg;
    }

    final public function setSuccess(string $msg): void
    {
        $this->success = $msg;
    }

    final public function getSuccess(): ?string
    {
        return $this->success;
    }
}
