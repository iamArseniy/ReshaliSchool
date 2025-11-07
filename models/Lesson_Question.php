<?php
declare(strict_types=1);
namespace app\models;
use app\core\Model;

class Lesson_Question extends Model{
    private int $lesson_id;
    private int $question_id;

    public function __construct(?int $id, int $lesson_id, int $question_id)
    {
        parent::__construct($id);
        $this->lesson_id = $lesson_id;
        $this->question_id = $question_id;
    }

    public function getLessonId(): int
    {
        return $this->lesson_id;
    }

    public function setLessonId(int $lesson_id): void
    {
        $this->lesson_id = $lesson_id;
    }

    public function getQuestionId(): int
    {
        return $this->question_id;
    }

    public function setQuestionId(int $question_id): void
    {
        $this->question_id = $question_id;
    }

    
}