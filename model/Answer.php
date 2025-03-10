<?php

require_once "framework/Model.php";
require_once 'model/Question.php';
require_once 'model/Instance.php';

class Answer extends Model {
    public function __construct(public int $instance, public int $question, public string $value) {
        
    }

    public static function delete_answers(int $question) : bool {
        $query = self::execute("DELETE FROM answers WHERE question = :question", ["question" => $question]);
        if ($query->rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public static function get_answers_by_question(int $id_question) : array {
        $query = self::execute("SELECT * FROM answers WHERE question = :question", ["question" => $id_question]);
        $data = $query->fetchAll();
        $answers = [];
        foreach($data as $row) {
            $answers[] = new Answer($row['instance'], $row['question'], $row['value']);
        }

        return $answers;
    }

    public static function get_answers_by_instance(int $id_instance) : array {
        $query = self::execute("SELECT * FROM answers WHERE instance = :instance", ["instance" => $id_instance]);
        $data = $query->fetchAll();
        $answers = [];
        foreach($data as $row) {
            $answers[] = new Answer($row['instance'], $row['question'], $row['value']);
        }

        return $answers;
    }

    public static function get_answer_by_instance_and_question(int $id_instance, int $id_question) : Answer|false {
        $query = self::execute("SELECT * FROM answers WHERE instance = :instance AND question = :question", ["instance" => $id_instance, 
        "question" => $id_question]);
        if ($query->rowCount() == 0) {
            return false;
        } else {
            $row = $query->fetch();
            return new Answer($row['instance'], $row['question'], $row['value']);
        }
    }

    public static function is_valid_date(string $date) : bool {
        $format = 'Y-m-d';
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    public static function errors_answers(int $id_question, string $answer) : string {
        $error = '';
        $question = Question::get_question_by_id($id_question);
        trim($answer);
        if($question->required == 1 && empty($answer)) {
            $error = "Field is required.";
        }

        if($question->type == 'date' && !self::is_valid_date($answer) && $question->required == 1) {
            $error = "Invalid date.";
        }

        
        if($question->type == 'email' && !filter_var($answer, FILTER_VALIDATE_EMAIL)) {
            $error = "Field must containt an email.";
        }

        return $error;
    }

    public static function get_idx_error_in_instance(int $instance) : ?int {
        $answers = self::get_answers_by_instance($instance);
        $list_idx_error = [];

        if(empty($answers)) {
            return null;
        }
 
        foreach ($answers as $answer) {
            $error = self::errors_answers($answer->question, $answer->value);
            if (!empty($error)) {
                $question = Question::get_question_by_id($answer->question);
                $list_idx_error[] = $question->idx;
            }
        }

        if (empty($list_idx_error)) {
            return null;
        }

        sort($list_idx_error);
        return $list_idx_error[0];

    }

    public function update_value(string $value, Question $question) : Answer|false {
        
        self::execute("UPDATE answers SET value=:value WHERE instance=:instance AND question=:question", 
        ["value"=>$value,"instance" => $this->instance, "question"=> $this->question]);
        
        $this->value = $value;
        return $this;

    }

    public function persist(Question $question) : Answer |false {
    
            self::execute("INSERT INTO answers(instance,question,value) VALUES(:instance,:question,:value)", ["instance"=>$this->instance, 
            "question"=>$this->question, "value"=>$this->value]);
            
            return $this;
       
    }

   
}