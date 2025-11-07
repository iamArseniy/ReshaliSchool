<?php
declare(strict_types=1);

namespace app\controllers;

use app\core\Application;
use app\mappers\ClientMapper;

class RegistrationController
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
        Application::$app->getRouter()->renderTemplate('registration', ['client' => $client, 'error' => null]);
    }

    public function postView(): void
    {
        $body = Application::$app->getRequest()->getBody();
        $client = $this->clientMapper->findByEmail($body['email']);
        if (!empty($body['email']) && $client) {
            if (!empty($body['email'] === $client->getEmail())) {
                Application::$app->getRouter()->renderTemplate('registration', ['client' => $client,
                    'error' => 'Пользователь с такой почтой уже зарегистрирован!']);
            }
        } else {
            try {
                if (!empty($body['user_password'])) {
                    $body['user_password'] = password_hash($body['user_password'], PASSWORD_DEFAULT);
                }

                $client = $this->clientMapper->createObject($body);
                $this->clientMapper->Insert($client);
                header("Location: /successfulRegistered");

            } catch (\PDOException $exception) {
                Application::$app->getLogger()->error($exception);
            }
        }
    }
}