<?php

namespace App\Controller;

use App\Model\Model;

abstract class Controller {
    // uso em toda tela que precisa de login, manda pro /login se n tiver sessão
    final protected static function isProtected(): void {
        if (!isset($_SESSION['user'])) {
            self::redirect('/login');
        }
    }

    final protected static function render(string $view, Model $model): void {
        include VIEWS . "/$view";
    }

    final protected static function isPost(): bool {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    // pra n repetir header+exit em todo controller
    final protected static function redirect(string $url): void {
        header("Location: $url");
        exit;
    }
}