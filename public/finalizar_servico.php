<?php
require_once __DIR__ . '/../config/auth_check.php';
require_once __DIR__ . '/../controllers/FinalizarServicoController.php';

$controller = new FinalizarServicoController();
$controller->handle();