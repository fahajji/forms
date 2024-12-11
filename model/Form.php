<?php

require_once "framework/Model.php";

class Form extends Model {
    public function __construct(public string $title, public string $description, public bool $public_form, public array $question = []) {
        
    }

    public function validate_title() : array {
        $errors = [];
        if(!(strlen($this->title) >= 3 || strlen($this->title) <= 60)) {
            $errors[] = "Title length must be between 3 and 60.";
        }

        return $errors;
    }

    public function persist() : Form {

        self::execute("INSERT INTO Form(title,description,public_form) VALUES(:title,:description,:public_form)", ["title"=>$this->title, 
        "description"=>$this->description, "public_form"=>$this->public_form]);

        return $this;
    }

}