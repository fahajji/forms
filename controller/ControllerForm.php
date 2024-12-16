<?php

require_once 'model/Form.php';
require_once 'framework/View.php';
require_once 'framework/Controller.php';
require_once 'model/User.php';



class ControllerForm extends Controller {

    public function index() : void {
        $this->confirm_public_form();
        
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

            $form = new Form($title, $owner, $description, $is_public);
            $errors = $form->validate_title();

            if (count($errors) == 0) {
                $form->persist();
            }
        }

        (new View("form"))->show(["title" => $title, "owner" => $owner, "description" => $description, "is_public" => $is_public, "errors" => $errors]);

    }
    

    public function edit_form() : void {
        $form = Form::get_form_by_id(3);
        $errors = [];

        if(isset($_POST['title']) || isset($_POST['description']) || isset($_POST['is_public'])) {
            $title = $_POST['title'];
            $description = $_POST['description'];
            $is_public = isset($_POST['is_public']) ? 1 : 0;
            

            $form->title = $title;
            $form->description = $description;
            $form->is_public = $is_public;

            $errors = $form->validate_title();
            if (count($errors) == 0) {
                $form->edit_persist();
                $this->redirect("form", "index");
            }
        }

        (new View("edit_form"))->show(["form" => $form, "errors" => $errors]);

    }

    public function confirm_public_form() {
        (new View("confirm_public_form"))->show([]);
    }

}

   



