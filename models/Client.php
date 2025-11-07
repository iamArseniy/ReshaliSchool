<?php
declare(strict_types=1);

namespace app\models;

use app\core\Model;

class Client extends Model
{
    private string $first_name;
    private string $second_name;
    private string $email;
    private string $user_password;
    private string $role;
    /**
     * @param string $first_name
     * @param string $second_name
     * @param string $email
     * @param string $user_password
     * @param string $role
     */
    public function __construct(?int $id, string $first_name, string $second_name, string $email, string $user_password, string $role)
    {
        parent::__construct($id);
        $this->first_name = $first_name;
        $this->second_name = $second_name;
        $this->email = $email;
        $this->user_password = $user_password;
        $this->role = $role;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function getFirstName(): string
    {
        return $this->first_name;
    }

    public function setFirstName(string $first_name): void
    {
        $this->first_name = $first_name;
    }

    public function getSecondName(): string
    {
        return $this->second_name;
    }

    public function setSecondName(string $second_name): void
    {
        $this->second_name = $second_name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getUserPassword(): string
    {
        return $this->user_password;
    }

    public function setUserPassword(string $user_password): void
    {
        $this->user_password = $user_password;
    }

}