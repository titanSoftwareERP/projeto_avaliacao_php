<?php

class LogoutController
{
    public function handle(): void
    {
        $_SESSION = [];

        session_destroy();

        header('Location: login.php');
        exit;
    }
}