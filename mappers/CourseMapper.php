<?php
namespace app\mappers;

use app\core\Mapper;
use app\core\Model;
use app\models\Course;

class CourseMapper extends Mapper
{
    private ?\PDOStatement $insert;
    private ?\PDOStatement $update;
    private ?\PDOStatement $delete;
    private ?\PDOStatement $select;
    private ?\PDOStatement $selectAll;

    private ?\PDOStatement $selectAllWithSubjectInfo;
    public function __construct(){
        parent::__construct();
        $this->insert = $this->getPdo()->prepare("INSERT INTO course(course_name, description, subject_id) VALUES (:course_name, :description, :subject_id)");
        $this->update = $this->getPdo()->prepare("UPDATE course SET course_name = :course_name,
                    description = :description,
                    subject_id = :subject_id,
               WHERE course_id = :course_id");

        $this->delete = $this->getPdo()->prepare("DELETE FROM course WHERE course_id = :course_id");

        $this->select = $this->getPdo()->prepare("SELECT * FROM course WHERE course_id = :course_id");

        $this->selectAll = $this->getPdo()->prepare("SELECT * FROM course");
        $this->selectAllWithSubjectInfo = $this->getPdo()->prepare("SELECT c.*, s.subject_name AS subject_name, s.image AS subject_image
        FROM course c
        JOIN subject s ON c.subject_id = s.subject_id");
    }
    protected function doInsert(Model $model): Model
    {
        $this->insert->execute([
            ":course_name"=>$model->getCourseName(),
            ":description"=>$model->getDescription(),
            ":subject_id"=>$model->getSubjectId()
        ]);
        $id = $this->getPdo()->lastInsertId();
        $model->setId($id);
        return $model;
    }

    protected function doUpdate(Model $model)
    {
        $this->update->execute([
            ":course_id"=>$model->getId(),
            ":course_name"=>$model->getCourseName(),
            ":description"=>$model->getDescription(),
            ":subject_id"=>$model->getSubjectId()
        ]);
    }

    protected function doDelete(Model $model)
    {
        $this->delete->execute([":course_id" => $model->getId()]);
    }

    protected function doSelect(int $id): array
    {
        $this->select->execute([
            ":course_id" => $id
        ]);
        return $this->select->fetch(\PDO::FETCH_NAMED);
    }

    protected function doSelectAll(): array
    {
        $this->selectAll->execute();
        return $this->selectAll->fetchAll(\PDO::FETCH_NAMED);
    }

    public function getInstance(): Mapper
    {
        return $this;
    }

    public function createObject(array $data): Model
    {
        return new Course(
            id: (array_key_exists("course_id", $data) ? $data["course_id"] : null),
            course_name: $data["course_name"],
            description: $data["description"],
            subject_id: $data["subject_id"]
        );
    }

    public function findAll(): array
    {
        $rows = $this->doSelectAll();
        $objects = [];

        foreach ($rows as $row) {
            $objects[] = $this->createObject($row);
        }

        return $objects;
    }

    public function findAllWithSubjectInfo(): array
    {
        $this->selectAllWithSubjectInfo->execute();
        $results = [];

        while ($row = $this->selectAllWithSubjectInfo->fetch(\PDO::FETCH_ASSOC)) {
            $course = new Course(
                id: $row['course_id'],
                course_name: $row['course_name'],
                description: $row['description'],
                subject_id: $row['subject_id']
            );
            $course->setSubjectName($row['subject_name']);
            $course->setSubjectImage($row['subject_image']);

            $results[] = $course;
        }


        return $results;
    }



}