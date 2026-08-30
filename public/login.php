<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/LoginController.php';

$controller = new LoginController();
$controller->handle();