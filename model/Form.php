<?php

require_once "framework/Model.php";
require_once 'model/User.php';

class Form extends Model {
    public function __construct(public string $title, public string $description, public User $owner, public bool $is_public) {
        
    }

    public function validate_title() : array {
        $errors = [];
        if(!(strlen($this->title) >= 3 && strlen($this->title) <= 60)) {
            $errors[] = "Title length must be between 3 and 60.";
        }

        return $errors;
    }

    public function persist() : Form {

        self::execute("INSERT INTO Forms(title,description,owner,is_public) VALUES(:title,:description,:owner,:is_public)", ["title"=>$this->title, 
        "description"=>$this->description,"owner" =>$this->owner->full_name, "is_public"=>$this->is_public ? 1 : 0]);

        return $this;
    }

}