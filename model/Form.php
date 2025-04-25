<?php

require_once "framework/Model.php";
require_once 'model/User.php';

class Form extends Model {
    public function __construct(public string $title, public int $owner, public bool $is_public, public ?string $description = NULL, public ?int $id = NULL) {
        
    }

    public function validate_title() : array {
        $errors = [];
        $form = self::get_form_by_title_and_owner($this->title, $this->owner);
        if($form) {
            $errors[] = "A form already exists with the same title and user.";
        }
        if(!(strlen($this->title) >= 3 && strlen($this->title) <= 60)) {
            $errors[] = "Title length must be between 3 and 60.";
        }
        return $errors;
    }

    public function validate_description() : string {
        $error = '';
        if (!empty($this->description) && strlen($this->description) < 3) {
            $error = "Description must be at least 3 characters long.";
        }
        return $error;
    }
    


    public static function get_form_by_id(int $id) : Form|false {
        $query = self::execute("SELECT * FROM forms WHERE id=:id", ["id" => $id]);
        if ($query->rowCount() == 0) {
            return false;
        } else {
            $row = $query->fetch();
            return new Form($row['title'], $row['owner'], $row['is_public'], $row['description'], $row['id']);
        }
    }

    private static function get_form_by_title_and_owner(string $title, int $id_user) : Form|false {
        $query = self::execute("SELECT * FROM forms WHERE title=:title AND owner=:owner", ["title" => $title, "owner" => $id_user]);
        if ($query->rowCount() == 0) {
            return false;
        } else {
            $row = $query->fetch();
            return new Form($row['title'], $row['owner'], $row['is_public'], $row['description'], $row['id']);
        }
    }


    
    public static function get_forms($id_user) : array {
        $forms = [];
        $id_forms_user_access = User_form_accesses::get_forms_by_user_access($id_user); 

        if (!empty($id_forms_user_access)) {
            foreach($id_forms_user_access as $id_form) {
                $query = self::execute("SELECT * FROM forms WHERE id=:id", ["id" => $id_form]);
                $row = $query->fetch();
                $forms[] = new Form($row['title'], $row['owner'], $row['is_public'], $row['description'], $row['id']);
            }
        }
        
        $query = self::execute("SELECT * FROM forms WHERE owner=:owner OR is_public=1", ["owner" => $id_user]);
        $data = $query->fetchAll();
        foreach($data as $row) {
            $forms[] = new Form($row['title'], $row['owner'], $row['is_public'], $row['description'], $row['id']);
        }

        usort($forms, fn($a, $b) => strcmp(strtolower($a->title), strtolower($b->title)));
        return $forms;
    }

    public static function get_public_forms() : array {
        $query = self::execute("SELECT * FROM forms WHERE is_public = :is_public", ["is_public" => 1]);
        $data = $query->fetchAll();
        $forms = []; 
        foreach($data as $row) {
            $forms[] = new Form($row['title'], $row['owner'], $row['is_public'], $row['description'], $row['id']);
        }

        usort($forms, fn($a, $b) => strcmp(strtolower($a->title), strtolower($b->title)));
        return $forms;
    }

    public function get_last_idx() : int {
        $questions = Question::get_questions_by_id_form($this->id);
        return count($questions);
        
    }
    
    public function persist() : Form {
        if($this->id == NULL) {
            self::execute("INSERT INTO forms(title,description,owner,is_public) VALUES(:title,:description,:owner,:is_public)",
            ["title"=>$this->title, "description"=>$this->description,"owner" =>$this->owner, "is_public"=>$this->is_public ? 1 : 0]);
            $form = self::get_form_by_id(self::lastInsertId());
            $this->id = $form->id;
            return $this;       
        }

        return $this;
    }

    public function edit_persist() : Form {
        if(self::get_form_by_id($this->id)) {
             self::execute("UPDATE forms SET title=:title, description=:description, owner=:owner, is_public=:is_public WHERE id = :id",
                            ["title" => $this->title, "description" => $this->description, "owner" => $this->owner, "is_public" => $this->is_public ? 1 : 0, "id" => $this->id]);

        } else {
            self::execute("INSERT INTO forms(title,description,owner,is_public) VALUES(:title,:description,:owner,:is_public)",
                ["title"=>$this->title, "description"=>$this->description, "owner" =>$this->owner, "is_public"=>$this->is_public ? 1 : 0, "id"=>$this->id ]);
        }

        return $this;
    }

    public function delete() : void {
        if(self::get_form_by_id($this->id)) {
            $query = self::execute("DELETE FROM forms WHERE id = :id", ["id" => $this->id]);
            $questions = Question::get_questions_by_id_form($this->id);
            foreach($questions as $row) {
                Question::delete_question_by_idx_and_id_form($row->id, $this->id);
            }
        }
    }

    public static function search_forms_by_title_as_json(string $query) : String {
        $forms = [];
        $query = '%' . $query . '%';
        $sql = "SELECT forms.*, users.full_name AS owner_fullname, instances.started, instances.completed
                FROM forms
                JOIN users ON forms.owner = users.id
                LEFT JOIN instances ON instances.form = forms.id
                WHERE (forms.title LIKE :query OR forms.description LIKE :query OR users.full_name LIKE :query)";
        $stmt = self::execute($sql, ['query' => $query]);
        $data = $stmt->fetchAll();

        foreach ($data as $row) {
            $forms[] = [
                'title' => $row['title'],
                'owner' => $row['owner'],
                'owner_fullname' => $row['owner_fullname'],
                'is_public' => $row['is_public'],
                'description' => $row['description'],
                'id' => $row['id'],
                'started' => $row['instance_started'] ?? '',
                'completed' => $row['instance_completed'] ?? null,
            ];
        }

        usort($forms, fn($a, $b) => strcmp(strtolower($a['title']), strtolower($b['title'])));
        return json_encode($forms);
    }

}