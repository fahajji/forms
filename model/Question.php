<?php

require_once "framework/Model.php";
require_once 'model/Answer.php';
require_once 'model/Type_question.php';

class Question extends Model {
    public function __construct(public int $form, public int $idx, public string $title, public string $type, public bool $required, public ?string $description = NULL, public ?int $id = NULL) {

    }

    public function validate_title() : string|false {
        $error_title = [];
        if(!(strlen($this->title) >= 3 && strlen($this->title) <= 60)) {
            $error_title = "Title length must be between 3 and 60.";
            return $error_title;
        } else {
            return false;
        }

    }

    public function validate_type() : string|false {
        $error_type = '';
        if(empty($this->type)) {
            $error_type = "Type must not be empty.";
            return $error_type;
        } else {
            return false;
        }
    }

    public static function is_valid_date(string $date) : bool {
        $format = 'd/m/Y';
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    public static function validate_answer(int $id_question, string $answer) : string {
        $error = '';
        $question = self::get_question_by_id($id_question);
        trim($answer);
        if($question->required && empty($answer)) {
            $error = "Field is required.";
        }

        if($question->type == Type_question::DATE->value && !self::is_valid_date($answer)) {
            $error = "Invalid date.";
        }

        
        if($question->type == Type_question::EMAIL->value && !filter_var($answer, FILTER_VALIDATE_EMAIL)) {
            $error = "Field must containt an email.";
        }

        return $error;
    }

    public static function get_question_by_id($id_question) : Question|false {
        $query = self::execute("SELECT * FROM Questions where id = :id", ["id" => $id_question]);
        if ($query->rowCount() == 0) {
            return false;
        } else {
            $row = $query->fetch();
            return new Question($row['form'], $row['idx'], $row['title'], $row['type'], $row['required'], $row['description'], $row['id']);
        }
    }

    public static function get_questions_by_id_form(int $id_form) : array {
        $query = self::execute("SELECT * FROM Questions WHERE form = :form", ["form" => $id_form]);
        $data = $query->fetchAll();
        $questions = [];
        foreach($data as $row) {
            $questions[] = new Question($row['form'], $row['idx'], $row['title'], $row['type'], $row['required'], $row['description'], $row['id']);
        }
        return $questions;
        
    }

    public static function get_question_by_idx_and_form(int $idx, int $form) : Question|false {
        $query = self::execute("SELECT * FROM Questions WHERE idx = :idx AND form = :form", ["idx" => $idx, "form" => $form]);
        $row = $query->fetch();
        if($query->rowCount() == 0) {
            return false;
        } else {
            return new Question($row['form'], $row['idx'], $row['title'], $row['type'], $row['required'], $row['description'], $row['id']);
        }
    }

    //suppression de la question par son id et de ses dépendances
    public static function delete_question(int $id_question, $id_form) : bool {
        $query = self::execute("DELETE FROM Questions WHERE id = :id", ["id" => $id_question]);
        if($query->rowCount() == 0) {
            return false;
        }
        
        
        //Récupération des instances à supprimer
        $instances = Instance::get_instances_by_form($id_form);
        foreach($instances as $row) {
            $query = self::execute("DELETE FROM Instances WHERE id = :id AND form = :form", ["id" => $row->id, "form" => $id_form]);  
        }

        if($query->rowCount() == 0) {
            return false;
        }

        Answer::delete_answers($id_question);

        return true;
        
     }

     public function persist() : Question|false {
        if($this->id == NULL) {
            $error_title = $this->validate_title();
            $error_type = $this->validate_type();
            if(empty($error_title) && (empty($error_type))) {
                self::execute("INSERT INTO Questions(form,idx,title,type,required,description) VALUES(:form,:idx,:title,:type,:required,:description)", 
                ["form" => $this->form, "idx" => $this->idx, "title" => $this->title, "type" => $this->type, "required" => $this->required, "description" => $this->description]);
                $question = self::get_question_by_id(self::lastInsertId());
                $this->id = $$question->id;
                return $this;
            } else {
                return false;
            }
        }
     }


    //gestion de la montée ou la déscente d'une question dans l'ordre d'affichage des questions
    public static function inversion_question(int $old_idx, $new_idx, int $form): void {
        
        $replaced = self::get_question_by_idx_and_form($old_idx, $form);
        $replacement = self::get_question_by_idx_and_form($new_idx, $form);

        
        self::execute(
            "UPDATE Questions SET idx = :tmp_idx WHERE idx = :current_idx AND form = :form",
            ["tmp_idx" => 99, "current_idx" => $replaced->idx, "form" => $form]
        );
    
        self::execute(
            "UPDATE Questions SET idx = :new_idx WHERE idx = :current_idx AND form = :form",
            ["new_idx" => $replaced->idx, "current_idx" => $replacement->idx, "form" => $form]
        );
    
        self::execute(
            "UPDATE Questions SET idx = :new_idx WHERE idx = :tmp_idx AND form = :form",
            ["new_idx" => $replacement->idx, "tmp_idx" => 99, "form" => $form]
        );
    }
}