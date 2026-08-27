<?php

namespace App\Model;

abstract class Model
{
    public array $rows = [];

    private array $errors = [];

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
}
