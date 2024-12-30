<?php

require_once "framework/Model.php";
require_once 'model/Question.php';
require_once 'model/Instance.php';

class Answer extends Model {
    public function __construct(public int $instance, public int $question, public string $value) {
        
    }

    public static function delete_answers(int $question) : bool {
        $query = self::execute("DELETE FROM Answers WHERE question = :question", ["question" => $question]);
        if ($query->rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function get_answers_by_question() : array {
        $query = self::execute("SELECT * FROM Answers WHERE question = :question", ["question" => $this->question]);
        $data = $query->fetchAll();
        $answers = [];
        foreach($data as $answer) {
            $answers = $answer['value'];
        }

        return $answers;
    }

   
}