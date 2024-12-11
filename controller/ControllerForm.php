<?php

require_once 'model/Form.php';
require_once 'framework/View.php';
require_once 'framework/Controller.php';

class ControllerForm extends Controller {

    public function index() : void {
        $this->form();
        
    }

    public function form() : void {
        $title = '';
        $description = '';
        $public_form = false;
        $errors = [];

        if(isset($_POST['title']) && isset($_POST['description']) && isset($_POST['public_form'])) {
            $title = ($_POST['title']);
            $description = ($_POST['description']);
            $public_form = ($_POST['public_form']);

            $form = new Form($title, $description, $public_form);
            $errors = $form->validate_title();

            if (count($errors) == 0) {
                $form->persist();
            }
        }

        (new view("form"))->show(["title" => $title, "description" => $description, "public_form" => $public_form, "errors" => $errors]);

    }
}


