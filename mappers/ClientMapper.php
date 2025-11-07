<?php

namespace app\mappers;

use app\core\Mapper;
use app\core\Model;
use app\models\Client;

class ClientMapper extends Mapper
{
    private ?\PDOStatement $insert;
    private ?\PDOStatement $update;
    private ?\PDOStatement $delete;
    private ?\PDOStatement $select;
    private ?\PDOStatement $selectAll;
    private ?\PDOStatement $selectByEmail;

    public function __construct()
    {
        parent::__construct();

        $this->insert = $this->getPdo()->prepare("INSERT INTO clients(first_name, second_name, email, user_password, role) VALUES (:first_name, :second_name, :email, :user_password, :role)");
        $this->update = $this->getPdo()->prepare("UPDATE clients SET first_name = :first_name,
                    second_name = :second_name,
                    email = :email,
                    user_password = :user_password,
                    role = :role
               WHERE id = :id");

        $this->delete = $this->getPdo()->prepare("DELETE FROM clients WHERE id = :id");

        $this->select = $this->getPdo()->prepare("SELECT * FROM clients WHERE id = :id");

        $this->selectAll = $this->getPdo()->prepare("SELECT * FROM clients");
        $this->selectByEmail = $this->getPdo()->prepare("SELECT * FROM clients WHERE email = :email");

    }

    protected function doInsert(Model $model): Model
    {
        $this->insert->execute([
            ":first_name" => $model->getFirstName(),
            ":second_name" => $model->getSecondName(),
            ":email" => $model->getEmail(),
            ":user_password" =>$model->getUserPassword(),
            ":role" => $model->getRole()
        ]);
        $id = $this->getPdo()->lastInsertId();
        $model->setId($id);
        return $model;
    }

    protected function doUpdate(Model $model)
    {
        $this->update->execute([
            ":id" => $model->getId(),
            ":first_name" => $model->getFirstName(),
            ":second_name" => $model->getSecondName(),
            ":email" => $model->getEmail(),
            ":user_password" => $model->getUserPassword(),
            ":role" => $model->getRole()
        ]);
    }

    protected function doDelete(Model $model)
    {
        $this->delete->execute([
            ":id" => $model->getId()
        ]);
    }

    protected function doSelect(int $id): array
    {
        $this->select->execute([
            ":id" => $id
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

    public function findByEmail(string $email): ?Client
    {
        $this->selectByEmail->execute([":email" => $email]);
        $data = $this->selectByEmail->fetch(\PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new Client(
            id: $data["id"],
            first_name: $data["first_name"],
            second_name: $data["second_name"],
            email: $data["email"],
            user_password: $data["user_password"],
            role: $data["role"]

        );
    }

    public function createObject(array $data): Model
    {
        return new Client(
            id: (array_key_exists("id", $data) ? $data["data"] : null),
            first_name: $data["first_name"],
            second_name: $data["second_name"],
            email: $data["email"],
            user_password: $data["user_password"],
            role: $data["role"]
        );
    }

    public function findById(int $id): ?Client
    {
        $this->select->execute([':id' => $id]);
        $data = $this->select->fetch(\PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new Client(
            id: $data['id'],
            first_name: $data['first_name'],
            second_name: $data['second_name'],
            email: $data['email'],
            user_password: $data['user_password'],
            role: $data['role']
        );
    }

}