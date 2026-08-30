<?php
require_once __DIR__ . '/../config/auth_check.php';
require_once __DIR__ . '/../controllers/DashboardController.php';

$controller = new DashboardController();
$controller->handle();