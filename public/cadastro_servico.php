<?php
require_once __DIR__ . '/../config/auth_check.php';
require_once __DIR__ . '/../controllers/CadastroServicoController.php';

$controller = new CadastroServicoController();
$controller->handle();