<?php

namespace app\controllers;

use app\core\Application;
class LogoutController
{
    public function logout(): void
    {
        session_destroy();
        header('Location: /');
        exit;
    }
}
