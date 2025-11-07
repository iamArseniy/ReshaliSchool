<?php
namespace app\mappers;

use app\core\Mapper;
use app\core\Model;
use app\models\Lesson_Question;

class LessonQuestionMapper extends Mapper
{
    private ?\PDOStatement $insert;
    private ?\PDOStatement $update;
    private ?\PDOStatement $delete;
    private ?\PDOStatement $select;
    private ?\PDOStatement $selectAll;
    private ?\PDOStatement $selectByLessonId;
    public function __construct()
    {
        parent::__construct();
        $this->insert = $this->getPdo()->prepare("INSERT INTO lesson_question(lesson_id, question_id) VALUES (:lesson_id, :question_id)");
        $this->update = $this->getPdo()->prepare("UPDATE lesson_question SET lesson_id = :lesson_id,
                    question_id = :question_id,
               WHERE lesson_question_id = :lesson_question_id");

        $this->delete = $this->getPdo()->prepare("DELETE FROM lesson_question WHERE lesson_question_id = :lesson_question_id");

        $this->select = $this->getPdo()->prepare("SELECT * FROM lesson_question WHERE lesson_question_id = :lesson_question_id");

        $this->selectAll = $this->getPdo()->prepare("SELECT * FROM lesson_question");

        $this->selectByLessonId = $this->getPdo()->prepare("SELECT * FROM lesson_question WHERE lesson_id = :lesson_id");

    }

    protected function doInsert(Model $model): Model
    {
        $this->insert->execute([
            ":lesson_id" => $model->getLessonId(),
            ":question_id" => $model->getQuestionId(),
        ]);
        $id = $this->getPdo()->lastInsertId();
        $model->setId($id);
        return $model;
    }

    protected function doUpdate(Model $model)
    {
        $this->update->execute([
            ":lesson_question_id" => $model->getId(),
            ":lesson_id" => $model->getLessonId(),
            ":question_id" => $model->getQuestionId(),
        ]);
    }

    protected function doDelete(Model $model)
    {
        $this->delete->execute([":lesson_question_id" => $model->getId()]);
    }

    protected function doSelect(int $id): array
    {
        $this->select->execute([
            ":lesson_question_id" => $id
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
        return new Lesson_Question(
            id: $data["lesson_question_id"] ?? null,
            lesson_id: $data["lesson_id"],
            question_id: $data["question_id"],
        );
    }
    public function findByLessonId(int $lessonId): array
    {
        $this->selectByLessonId->execute([":lesson_id" => $lessonId]);
        $rawData = $this->selectByLessonId->fetchAll(\PDO::FETCH_NAMED);

        $result = [];
        foreach ($rawData as $row) {
            $result[] = $this->createObject($row);
        }
        return $result;
    }

}