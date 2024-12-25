<?php

require_once "framework/Model.php";
require_once 'model/Question.php';

class Answer extends Model {
    public function __construct(public int $instance, public int $question, public string $value) {
        
    }

    public static function get_instances_by_question(int $question) : array {
        $query = self::execute("SELECT * FROM Answers WHERE question = :question", ["question" => $question]);
        $data = $query->fetchAll();
        $instances = [];
        foreach($data as $row) {
            $instances[] = new Answer($row['instance'], $row['question'], $row['value']);
        }
        return $instances;
    }

    public static function delete_answers(int $question) : bool {
        $query = self::execute("DELETE FROM Answers WHERE question = :question", ["question" => $question]);
        if ($query->rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }

}