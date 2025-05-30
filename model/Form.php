<?php

require_once "framework/Model.php";
require_once "framework/Configuration.php";
require_once 'model/User.php';
require_once 'model/Question.php';
require_once 'model/Instance.php';
require_once 'utils/UrlHelper.php';

class Form extends Model {
    private int $min_title;
    private int $max_title;
    private int $min_description;

    public function __construct(public string $title, public int $owner, public bool $is_public, public ?string $description = NULL, public ?int $id = NULL) {
        $this->min_title = (int) Configuration::get('title_min_length', 3);
        $this->max_title = (int) Configuration::get('title_max_length', 60);
        $this->min_description = (int) Configuration::get('desc_min_length', 3);
    }

    public function validate_title() : array {
        $errors = [];
        $form = self::get_form_by_title_and_owner($this->title, $this->owner);
        if($form) {
            $errors[] = "A form already exists with the same title and user.";
        }
        if(!(strlen($this->title) >= $this->min_title && strlen($this->title) <= $this->max_title)) {
            $errors[] = "Title length must be between 3 and 60.";
        }
        return $errors;
    }

    public function validate_description() : string {
        $error = '';
        if (!empty($this->description) && strlen($this->description) < $this->min_description) {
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



    public static function get_forms($id_user): array {
        $forms = [];
        $added_ids = [];

        $id_forms_user_access = User_form_accesses::get_forms_by_user_access($id_user);
        if (!empty($id_forms_user_access)) {
            foreach ($id_forms_user_access as $id_form) {
                $query = self::execute("SELECT * FROM forms WHERE id=:id", ["id" => $id_form]);
                $row = $query->fetch();
                if ($row && !in_array($row['id'], $added_ids)) {
                    $forms[] = new Form($row['title'], $row['owner'], $row['is_public'], $row['description'], $row['id']);
                    $added_ids[] = $row['id'];
                }
            }
        }

        $query = self::execute("SELECT * FROM forms WHERE owner=:owner OR is_public=1", ["owner" => $id_user]);
        $data = $query->fetchAll();
        foreach ($data as $row) {
            if (!in_array($row['id'], $added_ids)) {
                $forms[] = new Form($row['title'], $row['owner'], $row['is_public'], $row['description'], $row['id']);
                $added_ids[] = $row['id'];
            }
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

    public static function filtered_form_objects(string $query, ?User $user = null): array {
        $ids = self::get_filtered_forms_raw($query, $user);
        return array_map(fn($id) => Form::get_form_by_id($id), $ids);
    }

    public static function filtered_forms(string $query, ?User $user = null): array {
        $ids = self::get_filtered_forms_raw($query, $user);
        $result = [];
        foreach ($ids as $id) {
            $form = Form::get_form_by_id($id);
            $owner = User::get_user_by_id($form->owner);
            $instance = Instance::get_last_instance_by_form($form->id);
            $result[] = [
                'id' => $form->id,
                'title' => $form->title,
                'owner' => $form->owner,
                'is_public' => $form->is_public,
                'description' => $form->description,
                'fullname' => $owner->full_name ?? '',
                'started_in_words' => $instance?->started_in_words(),
                'completed_in_words' => $instance?->completed_in_words(),
                'can_manage' => $user ? $form->can_be_managed_by($user) : false,
                'can_open' => $form->can_open(),
                'colors' => Form_colors::get_colors_by_id_form($form->id),
            ];
        }
        return $result;
    }

    private static function get_filtered_forms_raw(string $query, ?User $user = null): array {
        $query = trim(strtolower($query));
        $forms = ($user === null || $user->role === "guest")
            ? self::get_public_forms()
            : self::get_forms($user->id);

        $filtered_ids = [];
        foreach ($forms as $form) {
            $owner = User::get_user_by_id($form->owner);
            $questions = Question::get_questions_by_id_form($form->id);
            $haystack = strtolower($form->title . ' ' . $form->description . ' ' . $owner->full_name);
            foreach ($questions as $q) {
                $haystack .= ' ' . strtolower($q->title ?? '') . ' ' . strtolower($q->description ?? '');
            }
            if ($query === '' || str_contains($haystack, $query)) {
                $filtered_ids[] = $form->id;
            }
        }

        return $filtered_ids;
    }

    public function can_be_managed_by(User $user): bool {
        return $this->owner == $user->id ||
            User_form_accesses::get_access_type_by_user_and_form($user->id, $this->id) === 'editor';
    }
    public function can_open(): bool {
        return count(Question::get_questions_by_id_form($this->id)) > 0;
    }

    public static function forms_to_assoc(array $forms, ?User $user = null): array {
        $result = [];
        foreach ($forms as $form) {
            $owner = User::get_user_by_id($form->owner);
            $instance = Instance::get_last_instance_by_form($form->id);

            $result[] = [
                'id' => $form->id,
                'title' => $form->title,
                'owner' => $form->owner,
                'is_public' => $form->is_public,
                'description' => $form->description,
                'fullname' => $owner->full_name ?? '',
                'started_in_words' => $instance?->started_in_words(),
                'completed_in_words' => $instance?->completed_in_words(),
                'can_manage' => $user ? $form->can_be_managed_by($user) : false,
                'can_open' => $form->can_open(),
                'colors' => Form_colors::get_colors_by_id_form($form->id),
            ];
        }
        return $result;
    }

}