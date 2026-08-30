<?php
require_once __DIR__ . '/../config/auth_check.php';
require_once __DIR__ . '/../controllers/EditarServicoController.php';

$controller = new EditarServicoController();
$controller->handle();