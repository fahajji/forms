<?php

require_once "framework/Model.php";
require_once 'model/User.php';

class Form extends Model {
    public function __construct(public string $title, public int $owner, public bool $is_public, public ?string $description = NULL, public ?int $id = NULL) {
        
    }

    public function validate_title() : string {
        $error = '';
        if(!(strlen($this->title) >= 3 && strlen($this->title) <= 60)) {
            $error = "Title length must be between 3 and 60.";
        }
        return $error;
    }

    public function validate_description() : string {
        $error = '';
        if (!empty($this->description) && strlen($this->description) < 3) {
            $error = "Description must be at least 3 characters long.";
        }
        return $error;
    }
    


    public static function get_form_by_id(int $id) : Form|false {
        $query = self::execute("SELECT * FROM Forms WHERE id=:id", ["id" => $id]);
        if ($query->rowCount() == 0) {
            return false;
        } else {
            $row = $query->fetch();
            return new Form($row['title'], $row['owner'], $row['is_public'], $row['description'], $row['id']);
        }
    }
    
    public static function get_forms() : array {
        $query = self::execute("SELECT * FROM Forms", []);
        $data = $query->fetchAll();
        $forms = []; 
        foreach($data as $row) {
            $forms[] = new Form($row['title'], $row['owner'], $row['is_public'], $row['description'], $row['id']);
        }
        return $forms;
    }

    public static function get_public_forms() : array {
        $query = self::execute("SELECT * FROM Forms WHERE is_public = :is_public", ["is_public" => 1]);
        $data = $query->fetchAll();
        $forms = []; 
        foreach($data as $row) {
            $forms[] = new Form($row['title'], $row['owner'], $row['is_public'], $row['description'], $row['id']);
        }
        return $forms;
    }

    public function get_last_idx() : int {
        $questions = Question::get_questions_by_id_form($this->id);
        return count($questions);
        
    }
    
    public function persist() : Form|false {
        if($this->id == NULL) {
            $error_title = $this->validate_title();
            $error_description = $this->validate_description();
            if(empty($error_title) && empty($error_description)) {
                self::execute("INSERT INTO Forms(title,description,owner,is_public) VALUES(:title,:description,:owner,:is_public)",
                ["title"=>$this->title, "description"=>$this->description,"owner" =>$this->owner, "is_public"=>$this->is_public ? 1 : 0]);
                $form = self::get_form_by_id(self::lastInsertId());
                $this->id = $form->id;
                return $this;
            } else {
                return false;
            }
        }
    }

    public function edit_persist() {
        if(self::get_form_by_id($this->id)) {
             self::execute("UPDATE Forms SET title=:title, description=:description, owner=:owner, is_public=:is_public WHERE id = :id",
                            ["title" => $this->title, "description" => $this->description, "owner" => $this->owner, "is_public" => $this->is_public ? 1 : 0, "id" => $this->id]);

        } else {
            self::execute("INSERT INTO Forms(title,description,owner,is_public) VALUES(:title,:description,:owner,:is_public)",
                ["title"=>$this->title, "description"=>$this->description, "owner" =>$this->owner, "is_public"=>$this->is_public ? 1 : 0, "id"=>$this->id ]);
        }

        return $this;
    }

    public function delete() : void {
        if(self::get_form_by_id($this->id)) {
            $query = self::execute("DELETE FROM Forms WHERE id = :id", ["id" => $this->id]);
            $questions = Question::get_questions_by_id_form($this->id);
            foreach($questions as $row) {
                Question::delete_question($row->id, $this->id);
            }
        }

    }

}