<?php

require_once 'model/Form.php';
require_once 'framework/View.php';
require_once 'framework/Controller.php';
require_once 'model/User.php';



class ControllerForm extends Controller {

    public function index() : void {
        $this->form();
        
    }

    public function form() : void {
        $title = '';
        $description = '';
        $owner = User::get_id_by_user($this->get_user_or_redirect());
        $is_public = false;
        $errors = [];

        if(isset($_POST['title']) && isset($_POST['description'])) {
            $title = $_POST['title'];
            $description = $_POST['description'];
            $is_public = isset($_POST['is_public']) ? TRUE : FALSE;

            $form = new Form($title, $description, $owner, $is_public);
            $errors = $form->validate_title();

            if (count($errors) == 0) {
                $form->persist();
            }
        }

        (new View("form"))->show(["title" => $title, "description" => $description, "owner" => $owner, "is_public" => $is_public, "errors" => $errors]);

    }

   
}


