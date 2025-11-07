<?php
namespace app\mappers;

use app\core\Mapper;
use app\core\Model;
use app\models\Client_Course;
use app\models\Course;

class ClientCourseMapper extends Mapper
{
    private ?\PDOStatement $insert;
    private ?\PDOStatement $update;
    private ?\PDOStatement $delete;
    private ?\PDOStatement $select;
    private ?\PDOStatement $selectAll;
    private ?\PDOStatement $findByClientId;
    private ?\PDOStatement $findByClientIdAndSubjectInfo;

    public function __construct()
    {
        parent::__construct();
        $this->insert = $this->getPdo()->prepare("INSERT INTO client_course(client_id, course_id) VALUES (:client_id, :course_id)");
        $this->update = $this->getPdo()->prepare("UPDATE client_course SET client_id = :client_id,
                    course_id = :course_id,
               WHERE client_course_id = :client_course_id");

        $this->delete = $this->getPdo()->prepare("DELETE FROM client_course WHERE client_course_id = :client_course_id");

        $this->select = $this->getPdo()->prepare("SELECT * FROM client_course WHERE client_course_id = :client_course_id");

        $this->selectAll = $this->getPdo()->prepare("SELECT * FROM client_course");
        $this->findByClientId = $this->getPdo()->prepare("SELECT course_id FROM client_course WHERE client_id = :client_id");
        $this->findByClientIdAndSubjectInfo = $this->getPdo()->prepare("SELECT c.*, s.subject_name AS subject_name, s.image AS subject_image
        FROM 
            course c
        JOIN client_course cc ON c.course_id = cc.course_id
        JOIN subject s ON c.subject_id = s.subject_id
        WHERE cc.client_id = :client_id;");
    }

    protected function doInsert(Model $model): Model
    {
        $this->insert->execute([
            ":client_id" => $model->getClientId(),
            ":course_id" => $model->getCourseId()
        ]);
        $id = $this->getPdo()->lastInsertId();
        $model->setId($id);
        return $model;
    }

    protected function doUpdate(Model $model)
    {
        $this->update->execute([
            ":client_course_id" => $model->getId(),
            ":client_id" => $model->getClientId(),
            ":course_id" => $model->getCourseId()
        ]);
    }

    protected function doDelete(Model $model)
    {
        $this->delete->execute([":client_course_id" => $model->getId()]);
    }

    protected function doSelect(int $id): array
    {
        $this->select->execute([
            ":client_course_id" => $id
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
        return new Client_Course(
            id: (array_key_exists("client_course_id", $data) ? $data["client_course_id"] : null),
            client_id: $data["client_id"],
            course_id: $data["course_id"],
        );
    }
    public function findByClientId(int $id): array
    {
        $this->findByClientId->execute([
            ":client_id" => $id
        ]);
        return $this->findByClientId->fetchAll(\PDO::FETCH_COLUMN);
    }
    public function findByClientIdAndSubjectInfo(int $id): array
    {
        $this->findByClientIdAndSubjectInfo->execute([
            ":client_id" => $id
        ]);
        $results = [];

        while ($row = $this->findByClientIdAndSubjectInfo->fetch(\PDO::FETCH_ASSOC)) {
            $course = new Course(
                $row['course_id'],
                $row['course_name'],
                $row['description'],
                $row['subject_id']
            );
            $course->setSubjectName($row['subject_name']);
            $course->setSubjectImage($row['subject_image']);

            $results[] = $course;
        }

        return $results;
    }


}