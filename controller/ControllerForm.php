<?php

require_once 'model/Form.php';
require_once 'framework/View.php';
require_once 'framework/Controller.php';

class ControllerForm extends Controller {

    public function index() : void {
        if($this -> user_logged()) {
            $this -> redirect("", "");
        } else {
            (new View("index"))->show();
        }
    }

    public function Form() : void {
        $title = '';
        $description = '';
        $public_form = false;
        $error = [];

        if(isset($_POST['title']) && isset($_POST['description']) && isset($_POST['public_form'])) {
            $title = ($_POST['title']);
            $description = ($_POST['description']);;
            $public_form = ($_POST['public_form']);;
        }

    }
}


