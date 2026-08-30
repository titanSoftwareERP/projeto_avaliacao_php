<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/CadastroUsuarioController.php';

$controller = new CadastroUsuarioController();
$controller->handle();