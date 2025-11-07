<?php
declare(strict_types=1);
namespace app\controllers;
use app\mappers\ClientCourseMapper;
use app\mappers\ClientMapper;
use app\mappers\CourseMapper;
use app\mappers\LessonMapper;
use app\core\Application;

class CourseController
{
    private ClientMapper $clientMapper;
    private ClientCourseMapper $clientCourseMapper;
    private CourseMapper $courseMapper;
    private LessonMapper $lessonMapper;
    public function __construct()
    {
        $this->clientMapper = new ClientMapper();
        $this->clientCourseMapper = new ClientCourseMapper();
        $this->courseMapper = new CourseMapper();
        $this->lessonMapper = new LessonMapper();
    }
    public function getView(array $params): void
    {
        $clientId = $_SESSION['id'] ?? null;
        $client = null;

        if ($clientId) {
            $client = $this->clientMapper->findById($clientId);
        }


        if (!isset($params['courseId'])){
            http_response_code(400);
            echo "Course ID not specified.";
            return;
        }
        $courseId = (int) $params['courseId'];
        $course = $this->courseMapper->Select($courseId);
        $lessons = $this->lessonMapper->findByCourseId($courseId);

        if (!$course) {
            http_response_code(404);
            Application::$app->getRouter()->renderStatic("404.html");
            return;
        }
        $clientCourses = $this->clientCourseMapper->findByClientIdAndSubjectInfo($clientId);
        $clientCourseIds = array_map(fn($c) => $c->getId(), $clientCourses);
        if (!in_array($courseId, $clientCourseIds, true)) {
            http_response_code(403);
            Application::$app->getRouter()->renderStatic("404.html");
            return;
        }
        Application::$app->getRouter()->renderTemplate('course', [
            "course" => $course,
            "lessons" => $lessons,
            "client" => $client,
        ]);
    }
}