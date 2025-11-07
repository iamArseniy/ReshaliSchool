<?php
declare(strict_types=1);

namespace app\models;

use app\core\Model;

class Subject extends Model
{
    private string $subject_name;
    private string $description;
    private string $image;

    public function __construct(?int $id, string $subject_name, string $description, string $image)
    {
        parent::__construct($id);
        $this->subject_name = $subject_name;
        $this->description = $description;
        $this->image = $image;
    }

    public function getSubjectName(): string
    {
        return $this->subject_name;
    }

    public function setSubjectName(string $subject_name): void
    {
        $this->subject_name = $subject_name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getImage(): string
    {
        return $this->image;
    }

    public function setImage(string $image): void
    {
        $this->image = $image;
    }


}