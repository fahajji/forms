<?php

require_once "framework/Model.php";

class Question extends Model {
    public function __construct(public int $form, public int $idx, public string $title, public string $type, public bool $required, public ?string $description = NULL, public ?int $id = NULL) {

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

    public static function get_question_bi_idx(int $idx) : Question|false {
        $query = self::execute("SELECT * FROM Questions WHERE idx = :idx", ["idx" => $idx]);
        $row = $query->fetch();
        if($query->rowCount() == 0) {
            return false;
        } else {
            return new Question($row['form'], $row['idx'], $row['title'], $row['type'], $row['required'], $row['description'], $row['id']);
        }
    }

    public static function inversion_question_down(int $idx) : void {
        $replaced = self::get_question_bi_idx($idx);
        $replacement = self::get_question_bi_idx($idx + 1);


        /* self::execute("UPDATE Questions SET form=:form, idx=:idx, title=:title, type=:type, required=:required, description=:description, id=:id
         WHERE idx=:idx + 1", 
        ["form"=>$replaced->form, "idx"=>$replaced->idx, "title"=>$replaced->title, "type"=>$replaced->type, "required"=>$replaced->required, 
        "description"=>$replaced->description, "id"=>$replaced->id]);

        self::execute("UPDATE Questions SET form=:form, idx=:idx, title=:title, type=:type, required=:required, description=:description, id=:id
         WHERE idx=:idx", 
        ["form"=>$replacement->form, "idx"=>$replacement->idx, "title"=>$replacement->title, "type"=>$replacement->type, "required"=>$replacement->required, 
        "description"=>$replacement->description, "id"=>$replacement->id]); */
    }
}