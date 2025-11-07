<?php
namespace app\controllers;

use app\core\Application;
use app\mappers\ClientMapper;

class LoginController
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
        Application::$app->getRouter()->renderTemplate('login', [
            'error' => null, 'client' => $client
        ]);
    }

    public function login(): void
    {
        $body = Application::$app->getRequest()->getBody();
        $email = $body['email'];
        $password = $body['password'];

        $client  = $this->clientMapper->findByEmail($email);
        if ($client && password_verify($password, $client->getUserPassword())) {
            $_SESSION['id'] = $client->getId();
            header("Location: /home");
            exit;
        } else {
            Application::$app->getRouter()->renderTemplate("login", [
                'error' => 'Неверный логин или пароль',
                'client'=>null
            ]);
        }
    }
}