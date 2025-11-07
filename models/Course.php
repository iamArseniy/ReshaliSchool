<?php
declare(strict_types=1);

namespace app\models;

use app\core\Model;

class Course extends Model
{
    private string $course_name;
    private string $description;
    private int $subject_id;

    private string $subjectName;
    private ?string $subjectImage;


    public function __construct(?int $id, string $course_name, string $description, int $subject_id){
        parent::__construct($id);
        $this->course_name = $course_name;
        $this->description = $description;
        $this->subject_id = $subject_id;
    }

    public function getCourseName(): string
    {
        return $this->course_name;
    }

    public function setCourseName(string $course_name): void
    {
        $this->course_name = $course_name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getSubjectId(): int
    {
        return $this->subject_id;
    }

    public function setSubjectId(int $subject_id): void
    {
        $this->subject_id = $subject_id;
    }
    public function getSubjectName(): string { return $this->subjectName; }
    public function setSubjectName(string $name): void { $this->subjectName = $name; }

    public function getSubjectImage(): ?string { return $this->subjectImage; }
    public function setSubjectImage(?string $img): void { $this->subjectImage = $img; }

}