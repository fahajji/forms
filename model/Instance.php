<?php

require_once "framework/Model.php";
require_once 'model/Answer.php';

class Instance extends Model {
    public function __construct(public int $form, public int $user, public ?string $started = NULL, public ?string $completed = NULL, public ?int $id = NULL) {
        
    }

    
}