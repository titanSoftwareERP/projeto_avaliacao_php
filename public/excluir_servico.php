<?php
require_once __DIR__ . '/../config/auth_check.php';
require_once __DIR__ . '/../controllers/ExcluirServicoController.php';

$controller = new ExcluirServicoController();
$controller->handle();