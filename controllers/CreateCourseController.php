<?php
declare(strict_types=1);

namespace app\controllers;

use app\core\Application;
use app\mappers\CourseMapper;
use app\mappers\ClientMapper;
use app\mappers\SubjectMapper;

class CreateCourseController
{
    private CourseMapper $courseMapper;
    private ClientMapper $clientMapper;
    private SubjectMapper $subjectMapper;

    public function __construct()
    {
        $this->courseMapper = new CourseMapper();
        $this->clientMapper = new ClientMapper();
        $this->subjectMapper = new SubjectMapper();
    }
    public function getView(): void
    {
        $clientId = $_SESSION['id'] ?? null;
        $client = null;

        if ($clientId) {
            $client = $this->clientMapper->findById($clientId);
        }

        if (!$client || $client->getRole() !== 'admin') {
            http_response_code(403);
            Application::$app->getRouter()->renderStatic("404.html");
            exit();
        }

        $courses = $this->courseMapper->findAllWithSubjectInfo();
        $message = null;
        $subjects = $this->subjectMapper->SelectAll();

        if (isset($_GET['success'])) {
            $message = 'Вопрос успешно добавлен!';
        } elseif (isset($_GET['error'])) {
            $message = 'Произошла ошибка при добавлении вопроса.';
        }

        Application::$app->getRouter()->renderTemplate("createCourse", [
            'courses' => $courses,
            'message' => $message,
            'client' => $client,
            'subjects' => $subjects,
        ]);
    }

    public function createCourse(): void
    {
        $body = Application::$app->getRequest()->getBody();
        try {

            $course = $this->courseMapper->createObject($body);
            $this->courseMapper->Insert($course);
            header("Location: /createCourse?success=1");
            exit();
        } catch (\PDOException $exception) {

            Application::$app->getLogger()->error($exception);
            header("Location: /createCourse?error=1");
            exit();
        }
    }
}