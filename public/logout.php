<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/LogoutController.php';

$controller = new LogoutController();
$controller->handle();