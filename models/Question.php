<?php
declare(strict_types=1);
namespace app\models;
use app\core\Model;

class Question extends Model
{
    private string $question;
    private string $solution;
    private string $answer;

    public function __construct(?int $id, string $question, string $solution, string $answer){
        parent::__construct($id);
        $this->question = $question;
        $this->solution = $solution;
        $this->answer = $answer;
    }


    public function getQuestion(): string
    {
        return $this->question;
    }

    public function setQuestion(string $question): void
    {
        $this->question = $question;
    }

    public function getSolution(): string
    {
        return $this->solution;
    }

    public function setSolution(string $solution): void
    {
        $this->solution = $solution;
    }

    public function getAnswer(): string
    {
        return $this->answer;
    }

    public function setAnswer(string $answer): void
    {
        $this->answer = $answer;
    }

}