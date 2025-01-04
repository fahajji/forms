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

    public static function get_answers_by_question(int $id_question) : array {
        $query = self::execute("SELECT * FROM Answers WHERE question = :question", ["question" => $id_question]);
        $data = $query->fetchAll();
        $answers = [];
        foreach($data as $row) {
            $answers[] = new Answer($row['instance'], $row['question'], $row['value']);
        }

        return $answers;
    }

    public static function get_answers_by_instances(int $id_instance) : array {
        $query = self::execute("SELECT * FROM Answers WHERE instance = :instance", ["instance" => $id_instance]);
        $data = $query->fetchAll();
        $answers = [];
        foreach($data as $row) {
            $answers[] = new Answer($row['instance'], $row['question'], $row['value']);
        }

        return $answers;
    }

   
}