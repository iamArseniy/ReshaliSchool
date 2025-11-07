<?php
declare(strict_types=1);
namespace app\models;
use app\core\Model;
class Client_Course extends Model
{
    private int $client_id;
    private int $course_id;

    public function __construct(?int $id, int $client_id, int $course_id){
        parent::__construct($id);
        $this->client_id = $client_id;
        $this->course_id = $course_id;
    }

    public function getClientId(): int
    {
        return $this->client_id;
    }

    public function setClientId(int $client_id): void
    {
        $this->client_id = $client_id;
    }

    public function getCourseId(): int
    {
        return $this->course_id;
    }

    public function setCourseId(int $course_id): void
    {
        $this->course_id = $course_id;
    }

}