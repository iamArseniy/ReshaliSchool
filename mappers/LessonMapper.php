<?php
namespace app\mappers;

use app\core\Mapper;
use app\core\Model;
use app\models\Lesson;
class LessonMapper extends Mapper
{
    private ?\PDOStatement $insert;
    private ?\PDOStatement $update;
    private ?\PDOStatement $delete;
    private ?\PDOStatement $select;
    private ?\PDOStatement $selectAll;
    private ?\PDOStatement $selectByCourseId;

    public function __construct(){
        parent::__construct();
        $this->insert = $this->getPdo()->prepare("INSERT INTO lesson(lesson_name, description, course_id) VALUES (:lesson_name, :description, :course_id)");
        $this->update = $this->getPdo()->prepare("UPDATE lesson SET lesson_name = :lesson_name,
                    description = :description,
                    course_id = :course_id,
               WHERE lesson_id = :lesson_id");

        $this->delete = $this->getPdo()->prepare("DELETE FROM lesson WHERE lesson_id = :lesson_id");

        $this->select = $this->getPdo()->prepare("SELECT * FROM lesson WHERE lesson_id = :lesson_id");

        $this->selectAll = $this->getPdo()->prepare("SELECT * FROM lesson");
        $this->selectByCourseId = $this->getPdo()->prepare("SELECT * FROM lesson WHERE course_id = :course_id");
    }


    protected function doInsert(Model $model): Model
    {

        $this->insert->execute([
            ":lesson_name"=>$model->getLessonName(),
            ":description"=>$model->getDescription(),
            ":course_id"=>$model->getCourseId()
        ]);
        $id = $this->getPdo()->lastInsertId();
        $model->setId($id);
        return $model;
    }

    protected function doUpdate(Model $model)
    {
        $this->update->execute([
            ":lesson_id"=>$model->getId(),
            ":lesson_name"=>$model->getLessonName(),
            ":description"=>$model->getDescription(),
            ":course_id"=>$model->getCourseId()
        ]);
    }

    protected function doDelete(Model $model)
    {
        $this->delete->execute([":lesson_id" => $model->getId()]);
    }

    protected function doSelect(int $id): array
    {
        $this->select->execute([
            ":lesson_id" => $id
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
        return new Lesson(
            id: isset($data["lesson_id"]) ? (int)$data["lesson_id"] : null,
            lesson_name: $data["lesson_name"] ?? '',
            description: $data["description"] ?? '',
            course_id: isset($data["course_id"]) && is_numeric($data["course_id"]) ? (int)$data["course_id"] : null
        );
    }

    public function findByCourseId(int $courseId): array
    {
        $this->selectByCourseId->execute([":course_id" => $courseId]);
        $lessons = [];
        while ($row = $this->selectByCourseId->fetch(\PDO::FETCH_ASSOC)) {
            $lessons[] = $this->createObject($row);
        }
        return $lessons;
    }


}