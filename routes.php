<?php

use App\Controller\{
UsuarioController,
InicialController,
LoginController,
ServicoController
};

$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($url) {
    case '/':
        InicialController::index();
        break;

    case '/login':
        LoginController::login();
        break;

    case '/logout':
        LoginController::logout();
        break;

    case '/cadastro':
        UsuarioController::cadastro();
        break;

    case '/servico/cadastro':
        ServicoController::cadastro();
        break;

    case '/servico/excluir':
        ServicoController::excluir();
        break;

    case '/servico/finalizar':
        ServicoController::finalizar();
        break;
}