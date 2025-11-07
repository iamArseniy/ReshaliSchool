<?php
namespace app\mappers;

use app\core\Mapper;
use app\core\Model;
use app\models\Subject;
class SubjectMapper extends Mapper{

    private ?\PDOStatement $insert;
    private ?\PDOStatement $update;
    private ?\PDOStatement $delete;
    private ?\PDOStatement $select;
    private ?\PDOStatement $selectAll;

    public function __construct()
    {
        parent::__construct();

        $this->insert = $this->getPdo()->prepare("INSERT INTO subject(subject_name, description, image) VALUES (:subject_name, :description, :image)");
        $this->update = $this->getPdo()->prepare("UPDATE subject SET subject_name = :subject_name,
                    description = :description,
                    image = :image,
               WHERE subject_id = :subject_id");

        $this->delete = $this->getPdo()->prepare("DELETE FROM subject WHERE subject_id = :subject_id");

        $this->select = $this->getPdo()->prepare("SELECT * FROM subject WHERE subject_id = :subject_id");

        $this->selectAll = $this->getPdo()->prepare("SELECT * FROM subject");
    }
    protected function doInsert(Model $model): Model
    {
        $this->insert->execute([
            ":subject_name" => $model->getSubjectName(),
            ":description" => $model->getDescription(),
            ":image" => $model->getImage()
        ]);
        $id = $this->getPdo()->lastInsertId();
        $model->setId($id);
        return $model;
    }

    protected function doUpdate(Model $model)
    {
        $this->update->execute([
            ":subject_id" => $model->getId(),
            ":subject_name" => $model->getSubjectName(),
            ":description" => $model->getDescription(),
            ":image" => $model->getImage()
        ]);
    }

    protected function doDelete(Model $model)
    {
        $this->delete->execute([":subject_id" => $model->getId()]);
    }

    protected function doSelect(int $id): array
    {
        $this->select->execute([
            ":subject_id" => $id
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
        return new Subject(
            id: (array_key_exists("subject_id", $data) ? $data["subject_id"] : null),
            subject_name: $data["subject_name"],
            description: $data["description"],
            image: $data["image"]
        );
    }
}