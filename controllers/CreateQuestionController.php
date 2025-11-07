<?php
declare(strict_types=1);

namespace app\controllers;

use app\core\Application;
use app\mappers\QuestionMapper;
use app\models\Question;
use app\mappers\ClientMapper;

class CreateQuestionController
{
    private QuestionMapper $questionMapper;
    private ClientMapper $clientMapper;

    public function __construct()
    {
        $this->questionMapper = new QuestionMapper();
        $this->clientMapper = new ClientMapper();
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

        $questions = $this->questionMapper->SelectAll();
        $message = null;

        if (isset($_GET['success'])) {
            $message = 'Вопрос успешно добавлен!';
        } elseif (isset($_GET['error'])) {
            $message = 'Произошла ошибка при добавлении вопроса.';
        }

        Application::$app->getRouter()->renderTemplate("createQuestion", [
            'questions' => $questions,
            'message' => $message,
            'client' => $client
        ]);
    }


    public function createQuestion(): void
    {
        $body = Application::$app->getRequest()->getBody();
        try {
            $question = $this->questionMapper->createObject($body);
            $this->questionMapper->Insert($question);

            header("Location: /createQuestion?success=1");
            exit();

        } catch (\PDOException $exception) {
            Application::$app->getLogger()->error($exception);

            header("Location: /createQuestion?error=1");
            exit();
        }
    }
}