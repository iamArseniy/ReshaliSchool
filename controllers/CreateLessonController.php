<?php
declare(strict_types=1);

namespace app\controllers;

use app\core\Application;
use app\mappers\CourseMapper;
use app\mappers\ClientMapper;
use app\mappers\LessonMapper;
use app\mappers\LessonQuestionMapper;
use app\mappers\QuestionMapper;

class CreateLessonController
{
    private ClientMapper $clientMapper;
    private CourseMapper $courseMapper;
    private QuestionMapper $questionMapper;
    private LessonMapper $lessonMapper;
    private LessonQuestionMapper $lessonQuestionMapper;
    public function __construct()
    {
        $this->clientMapper = new ClientMapper();
        $this->courseMapper = new CourseMapper();
        $this->questionMapper = new QuestionMapper();
        $this->lessonMapper = new LessonMapper();
        $this->lessonQuestionMapper = new LessonQuestionMapper();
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

        try {
            $courses = $this->courseMapper->findAllWithSubjectInfo();
            $questions = $this->questionMapper->SelectAll();

            $message = null;
            if (isset($_GET['success'])) {
                $message = 'Урок успешно создан!';
            } elseif (isset($_GET['error'])) {
                $message = 'Произошла ошибка при создании урока.';
            }

            Application::$app->getRouter()->renderTemplate('createLesson', [
                'courses' => $courses,
                'client' => $client,
                'questions'=>$questions,
                'message' => $message,
            ]);
        } catch (\Throwable $e) {
            echo '<pre>';
            echo $e;
            echo '</pre>';
        }
    }

    public function createLesson(): void
    {
        $body = Application::$app->getRequest()->getBody();
        if (empty($body['lesson_name']) || !isset($body['course_id']) || !is_numeric($body['course_id'])) {
            header("Location: /createLesson?error=1");
            exit();
        }

        if (isset($body['description'])) {
            $body['description'] = $this->normalizeLineBreaks($body['description']);
        }

        $body['course_id'] = (int)$body['course_id'];
        $questionIds = $body['question_ids'] ?? [];
        try {
            $lesson = $this->lessonMapper->createObject($body);
            $lessonId = $this->lessonMapper->Insert($lesson)->getId();
            echo 'lol';
            if (!empty($questionIds)) {
                foreach ($questionIds as $questionId) {
                    $lessonQuestion = $this->lessonQuestionMapper->createObject([
                        'lesson_id' => $lessonId,
                        'question_id' => $questionId
                    ]);
                    $this->lessonQuestionMapper->Insert($lessonQuestion);
                }
            }
            header("Location: /createLesson?success=1");
            exit();

        } catch (\PDOException $exception) {
            Application::$app->getLogger()->error($exception);

            header("Location: /createLesson?error=1");
            exit();
        }
    }
    private function normalizeLineBreaks(string $text): string
    {
        $text = str_replace('&#13;&#10;', "\n", $text);
        $text = trim($text);
        $text = preg_replace('/\n{3,}/', "\n\n", $text);
        return $text;
    }

}