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

    public static function get_question_by_idx_and_form(int $idx, int $form) : Question|false {
        $query = self::execute("SELECT * FROM Questions WHERE idx = :idx AND form = :form", ["idx" => $idx, "form" => $form]);
        $row = $query->fetch();
        if($query->rowCount() == 0) {
            return false;
        } else {
            return new Question($row['form'], $row['idx'], $row['title'], $row['type'], $row['required'], $row['description'], $row['id']);
        }
    }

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