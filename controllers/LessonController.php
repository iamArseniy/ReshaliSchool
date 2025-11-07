<?php
declare(strict_types=1);
namespace app\controllers;
use app\mappers\ClientCourseMapper;
use app\mappers\ClientMapper;
use app\mappers\CourseMapper;
use app\mappers\LessonMapper;
use app\core\Application;
use app\mappers\LessonQuestionMapper;
use app\mappers\QuestionMapper;

class LessonController
{
    private ClientMapper $clientMapper;
    private ClientCourseMapper $clientCourseMapper;
    private CourseMapper $courseMapper;
    private LessonMapper $lessonMapper;
    private LessonQuestionMapper $lessonQuestionMapper;
    private QuestionMapper $questionMapper;
    public function __construct()
    {
        $this->clientMapper = new ClientMapper();
        $this->clientCourseMapper = new ClientCourseMapper();
        $this->courseMapper = new CourseMapper();
        $this->lessonMapper = new LessonMapper();
        $this->lessonQuestionMapper = new LessonQuestionMapper();
        $this->questionMapper = new QuestionMapper();
    }
    public function getView(array $params): void
    {
        $clientId = $_SESSION['id'] ?? null;
        $client = null;

        if ($clientId) {
            $client = $this->clientMapper->findById($clientId);
        }

        if (!isset($params['courseId']) || !isset($params['lessonId'])) {
            http_response_code(400);
            echo "Course or Lesson ID not specified.";
            return;
        }

        $courseId = (int)$params['courseId'];
        $lessonId = (int)$params['lessonId'];

        $course = $this->courseMapper->Select($courseId);
        $lesson = $this->lessonMapper->Select($lessonId);
        if (!$course || !$lesson) {
            http_response_code(404);
            echo "Course or Lesson not found.";
            return;
        }
        $lessonQuestions = $this->lessonQuestionMapper->findByLessonId($lessonId);
        $questions = [];
        foreach ($lessonQuestions as $entry) {
            $questionId = $entry->getQuestionId();
            $question = $this->questionMapper->Select((int)$questionId);
            if ($question) {
                $questions[] = $question;
            }
        }
        if ($lesson->getDescription()) {
            $lesson->setDescription($this->prepareForDisplay($lesson->getDescription()));
        }
        Application::$app->getRouter()->renderTemplate('lesson', [
            'course' => $course,
            'lesson' => $lesson,
            'client' => $client,
            'questions' => $questions
        ]);
    }
    private function prepareForDisplay(string $text): string
    {
        $text = htmlspecialchars_decode($text);
        $text = preg_replace("/\n{3,}/", "\n\n", $text);

        $text = preg_replace("/\n{2}/", "<br><br>", $text);
        $text = preg_replace("/(?<!<br>)\n/", "<br>", $text);
        $text = preg_replace('/(Ответ:.*?)(<br>|$)/iu', '<strong>$1</strong>$2', $text);

        return '<div class="theory-content">' . $text . '</div>';
    }

}