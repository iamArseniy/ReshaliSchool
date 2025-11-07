<?php
declare(strict_types=1);
namespace app\models;
use app\core\Model;

class Lesson extends Model
{
    private string $lesson_name;
    private string $description;
    private int $course_id;

    public function __construct(?int $id, string $lesson_name, string $description, int $course_id){
        parent::__construct($id);
        $this->lesson_name = $lesson_name;
        $this->description = $description;
        $this->course_id = $course_id;
    }

    public function getLessonName(): string
    {
        return $this->lesson_name;
    }

    public function setLessonName(string $lesson_name): void
    {
        $this->lesson_name = $lesson_name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getCourseId(): int
    {
        return $this->course_id;
    }

    public function setCourseId(int $course_id): void
    {
        $this->course_id = $course_id;
    }

}