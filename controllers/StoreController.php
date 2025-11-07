<?php
declare(strict_types=1);

namespace app\controllers;

use app\core\Application;
use app\mappers\CourseMapper;
use app\mappers\ClientMapper;
use app\mappers\ClientCourseMapper;

class StoreController
{
    private ClientMapper $clientMapper;
    private ClientCourseMapper $clientCourseMapper;
    private CourseMapper $courseMapper;
    public function __construct()
    {
        $this->clientMapper = new ClientMapper();
        $this->clientCourseMapper = new ClientCourseMapper();
        $this->courseMapper = new CourseMapper();
    }

    public function getView(): void
    {
        $clientId = $_SESSION['id'] ?? null;
        $client = null;

        if ($clientId) {
            $client = $this->clientMapper->findById($clientId);
        }
        try {
            $courses = $this->courseMapper->findAllWithSubjectInfo();
            Application::$app->getRouter()->renderTemplate('store', [
                'courses' => $courses,
                'client' => $client,
                'store_message'=>null
            ]);
        } catch (\Throwable $e) {
            echo '<pre>';
            echo $e;
            echo '</pre>';
        }
    }

    public function purchase(): void
    {
        $body = Application::$app->getRequest()->getBody();
        $course_id = $body['course_id'];
        $client_id = $_SESSION['id'] ?? null;
        if ($client_id) {
            $client = $this->clientMapper->findById($client_id);
        }
        try {
            $clientCourses = $this->clientCourseMapper->findByClientId($client_id);
        } catch (\Throwable $e) {
            echo "Ошибка: " . $e->getMessage();
            exit;
        }
        if (in_array($course_id, $clientCourses)) {
            $store_message = 'Вы уже приобрели этот курс!';
        } else{
            $body2 = [
                'client_id' => $client_id,
                'course_id' => $course_id,
            ];
            $client_course_item = $this->clientCourseMapper->createObject($body2);
            $this->clientCourseMapper->Insert($client_course_item);
            $store_message = 'Курс успешно добавлен!';
        }
        Application::$app->getRouter()->renderTemplate("store", [
            'client' => $client,
            'courses' => (new CourseMapper())->findAllWithSubjectInfo(),
            'store_message' => [
                'course_id' => $course_id,
                'text' => $store_message
            ]
        ]);

    }
}