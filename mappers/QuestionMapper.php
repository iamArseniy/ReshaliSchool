<?php

namespace app\mappers;

use app\core\Collection;
use app\core\Mapper;
use app\core\Model;
use app\models\Question;


class QuestionMapper extends Mapper
{
    private ?\PDOStatement $insert;
    private ?\PDOStatement $update;
    private ?\PDOStatement $delete;
    private ?\PDOStatement $select;
    private ?\PDOStatement $selectAll;

    public function __construct()
    {
        parent::__construct();
        $this->insert = $this->getPdo()->prepare("INSERT INTO question(question,solution, answer) VALUES ( :question, :solution, :answer)");
        $this->update = $this->getPdo()->prepare("UPDATE question SET 
                    question = :question,
                    solution = :solution,
                    answer = :answer
               WHERE question_id = :question_id");

        $this->delete = $this->getPdo()->prepare("DELETE FROM question WHERE question_id = :question_id");

        $this->select = $this->getPdo()->prepare("SELECT * FROM question WHERE question_id = :question_id");

        $this->selectAll = $this->getPdo()->prepare("SELECT * FROM question");
    }

    protected function doInsert(Model $model): Model
    {
        $this->insert->execute([
            ":question" => $model->getQuestion(),
            ":solution" => $model->getSolution(),
            ":answer" => $model->getAnswer()
        ]);
        $id = $this->getPdo()->lastInsertId();
        $model->setId($id);
        return $model;
    }

    protected function doUpdate(Model $model)
    {
        $this->update->execute([
            ":question_id" => $model->getId(),
            ":question" => $model->getQuestion(),
            ":solution" => $model->getSolution(),
            ":answer" => $model->getAnswer()
        ]);
    }

    protected function doDelete(Model $model)
    {
        $this->delete->execute([":question_id" => $model->getId()]);
    }

    protected function doSelect(int $id): array
    {
        $this->select->execute([
            ":question_id" => $id
        ]);
        return $this->select->fetch(\PDO::FETCH_NAMED);
    }

//    protected function doSelectAll(): array
//    {
//        $this->selectAll->execute();
//        return $this->selectAll->fetchAll(\PDO::FETCH_NAMED);
//    }
    protected function doSelectAll(): array
    {
        if (!$this->selectAll->execute()) {
            $errorInfo = $this->selectAll->errorInfo();
            throw new \RuntimeException("SQL error: " . implode(", ", $errorInfo));
        }
        $rows = $this->selectAll->fetchAll(\PDO::FETCH_NAMED);
        if ($rows === false) {
            throw new \RuntimeException("fetchAll returned false");
        }
        return $rows;
    }


    public function getInstance(): Mapper
    {
        return $this;
    }

    public function createObject(array $data): Model
    {
        return new Question(
            id: (array_key_exists("question_id", $data) ? $data["question_id"] : null),
            question: $data["question"],
            solution: $data["solution"],
            answer: $data["answer"],
        );
    }
    public function findAll(): array
    {
        $rows = $this->doSelectAll();
        $questions = [];
        foreach ($rows as $row) {
            $questions[] = $this->createObject($row);
        }
        return $questions;
    }


}