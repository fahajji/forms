<?php

require_once "framework/Model.php";
require_once 'model/Answer.php';
require_once 'model/Type_question.php';

class Question extends Model {

    private int $min_title;
    private int $max_title;
    private int $min_description;
    public function __construct(public int $form, public int $idx, public string $title, public string $type, public bool $required, public ?string $description = NULL, public ?int $id = NULL) {
        $this->min_title = (int) Configuration::get('title_min_length', 3);
        $this->max_title = (int) Configuration::get('title_max_length', 60);
        $this->min_description = (int) Configuration::get('desc_min_length', 3);
    }

    public static function validate_title_js($title, $id_question, $id_form) : string {
        $error = '';
        $question = self::get_question_by_title_and_form($title, $id_form);
        if($question != false && $question->id != $id_question) {
            $error = "Title is not available.";
        }
        return $error;
    }

    public function validate_title() : array {
        $errors = [];
        $question = self::get_question_by_title_and_form($this->title, $this->form);
        if($question != false && $question->id != $this->id) {
            $errors[] = "A question with the same title already exists in the form.";
        }
        if(!(strlen($this->title) >= $this->min_title && strlen($this->title) <= $this->max_title)) {
            $errors[] = "Title length must be between 3 and 60.";
        }
        return $errors;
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

    public function validate_description() : string {
        $error = '';
        if (!empty($this->description) && strlen($this->description) < $this->min_description) {
            $error = "Description must be at least 3 characters long.";
        }
        return $error;
    }

    public static function get_question_by_id($id_question) : Question|false {
        $query = self::execute("SELECT * FROM questions where id = :id", ["id" => $id_question]);
        if ($query->rowCount() == 0) {
            return false;
        } else {
            $row = $query->fetch();
            return new Question($row['form'], $row['idx'], $row['title'], $row['type'], $row['required'], $row['description'], $row['id']);
        }
    }

    public static function get_questions_by_id_form(int $id_form) : array {
        $query = self::execute("SELECT * FROM questions WHERE form = :form", ["form" => $id_form]);
        $data = $query->fetchAll();
        $questions = [];
        foreach($data as $row) {
            $questions[] = new Question($row['form'], $row['idx'], $row['title'], $row['type'], $row['required'], $row['description'], $row['id']);
        }
        return $questions;
        
    }

    public static function get_question_by_idx_and_form(int $idx, int $form) : Question|false {
        $query = self::execute("SELECT * FROM questions WHERE idx = :idx AND form = :form", ["idx" => $idx, "form" => $form]);
        $row = $query->fetch();
        if($query->rowCount() == 0) {
            return false;
        } else {
            return new Question($row['form'], $row['idx'], $row['title'], $row['type'], $row['required'], $row['description'], $row['id']);
        }
    }

    public static function get_question_by_title_and_form(string $title, int $id_form) : Question|false {
        $query = self::execute("SELECT * FROM questions WHERE title = :title AND form = :form", ["title" => $title, "form" => $id_form]);
        $row = $query->fetch();
        if($query->rowCount() == 0) {
            return false;
        } else {
            return new Question($row['form'], $row['idx'], $row['title'], $row['type'], $row['required'], $row['description'], $row['id']);
        }
        
    }

    public function delete() : bool {
        $query = self::execute("DELETE FROM questions WHERE id = :id", ["id" => $this->id]);
        if($query->rowCount() == 0) {
            return false;
        }
        return true;
    }

    //suppression de la question par son id et de ses dépendances
    public static function delete_question_by_idx_and_id_form(int $id_question, $id_form) : bool {
        $query = self::execute("DELETE FROM questions WHERE id = :id", ["id" => $id_question]);
        if($query->rowCount() == 0) {
            return false;
        }
        
        
        //Récupération des instances à supprimer
        $instances = Instance::get_instances_by_form($id_form);
        foreach($instances as $row) {
            $query = self::execute("DELETE FROM instances WHERE id = :id AND form = :form", ["id" => $row->id, "form" => $id_form]);  
        }

        if($query->rowCount() == 0) {
            return false;
        }

        Answer::delete_answers($id_question);

        return true;
        
     }

     public function persist() : Question {
        if(self::get_question_by_id($this->id)) {
            self::execute("UPDATE questions SET title=:title, description=:description, type=:type, required=:required WHERE id=:id",
            ["id" => $this->id, "title" => $this->title, "description" => $this->description, "type" => $this->type, "required" => $this->required]);

        } else {
            self::execute("INSERT INTO questions(form,idx,title,type,required,description) VALUES(:form,:idx,:title,:type,:required,:description)",
            ["form" => $this->form, "idx" => $this->idx, "title" => $this->title, "type" => $this->type, "required" => $this->required, "description" => $this->description]);
            $question = self::get_question_by_id(self::lastInsertId());
            $this->id = $question->id;
        }
        return $this;
     }

    public static function update_question_order(array $question_ids, int $form_id): void {
        foreach ($question_ids as $idx => $question_id) {
            self::execute(
                "UPDATE questions SET idx = :idx WHERE id = :id AND form = :form",
                ["idx" => $idx + 1000, "id" => intval($question_id), "form" => $form_id]
            );
        }

        foreach ($question_ids as $idx => $question_id) {
            self::execute(
                "UPDATE questions SET idx = :idx WHERE id = :id AND form = :form",
                ["idx" => $idx + 1, "id" => intval($question_id), "form" => $form_id]
            );
        }

    }

    //gestion de la montée ou la déscente d'une question dans l'ordre d'affichage des questions
    public static function inversion_question(int $old_idx, int $new_idx, int $form): void {
        $replaced = self::get_question_by_idx_and_form($old_idx, $form);
        $replacement = self::get_question_by_idx_and_form($new_idx, $form);

        $tmpIdx = -1; // Valeur temporaire sûre

        self::execute(
            "UPDATE questions SET idx = :tmp_idx WHERE idx = :current_idx AND form = :form",
            ["tmp_idx" => $tmpIdx, "current_idx" => $replaced->idx, "form" => $form]
        );

        self::execute(
            "UPDATE questions SET idx = :new_idx WHERE idx = :current_idx AND form = :form",
            ["new_idx" => $replaced->idx, "current_idx" => $replacement->idx, "form" => $form]
        );

        self::execute(
            "UPDATE questions SET idx = :new_idx WHERE idx = :tmp_idx AND form = :form",
            ["new_idx" => $replacement->idx, "tmp_idx" => $tmpIdx, "form" => $form]
        );
    }

}