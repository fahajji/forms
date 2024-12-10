<?php

require_once "framework/Model.php";

class Form extends Model {
    public function __construct(public string $title, public string $description, public bool $public_form) {
        
    }
}