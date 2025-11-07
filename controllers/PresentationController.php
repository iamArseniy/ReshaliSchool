<?php

declare(strict_types=1);

namespace app\controllers;

use app\core\Application;
use app\models\UserClassWork;

class PresentationController
{
    public function getView()
    {
        Application::$app->getRouter()->renderTemplate("index", ["post_action"=>"handle"]);
    }

    public function handleView()
    {
        $body = Application::$app->getRequest()->getBody();
        try {
            $mapper = new UserClassMapper();
            $user = $mapper->createObject($body);
            $mapper->Insert($user);
            $users = $mapper->SelectAll();
            var_dump($users);
        } catch (\PDOException $exception) {
            Application::$app->getLogger()->error($exception);
        }
    }
}