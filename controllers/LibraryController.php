<?php
declare(strict_types=1);
namespace app\controllers;

use app\core\Application;
use app\mappers\CourseMapper;
use app\mappers\ClientMapper;
use app\mappers\ClientCourseMapper;
class LibraryController
{
    private ClientMapper $clientMapper;
    private ClientCourseMapper $clientCourseMapper;
    public function __construct()
    {
        $this->clientMapper = new ClientMapper();
        $this->clientCourseMapper = new ClientCourseMapper();
    }

    public function getView(): void
    {
        $clientId = $_SESSION['id'] ?? null;
        $client = null;

        if ($clientId) {
            $client = $this->clientMapper->findById($clientId);
        }
        try {
            if($client){
                $clientCourses = $this->clientCourseMapper->findByClientIdAndSubjectInfo($clientId);
                Application::$app->getRouter()->renderTemplate('library', [
                    'courses' => $clientCourses,
                    'client' => $client,
                ]);
            } else{
                Application::$app->getRouter()->renderTemplate('library', [
                    'courses' => [],
                    'client' => $client,
                ]);
            }
        } catch (\Throwable $e) {
            echo '<pre>';
            echo $e;
            echo '</pre>';
        }
    }
}