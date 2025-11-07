<?php
declare(strict_types=1);

namespace app\controllers;

use app\core\Application;
use app\mappers\ClientMapper;

class SuccessfulRegistered
{
    private ClientMapper $clientMapper;

    public function __construct()
    {
        $this->clientMapper = new ClientMapper();
    }

    public function getView(): void
    {
        $clientId = $_SESSION['id'] ?? null;
        $client = null;

        if ($clientId) {
            $client = $this->clientMapper->findById($clientId);
        }
        Application::$app->getRouter()->renderTemplate('successfulRegistered', ['client' => $client]);
    }
}