<?php

require_once 'model/Form.php';
require_once 'framework/View.php';
require_once 'framework/Controller.php';
require_once 'model/User.php';
require_once 'model/User_form_accesses.php';
require_once 'model/Question.php';



class ControllerForm extends Controller {

    public function index() : void {
        $this->confirm_delete_question();
        
    }

    public function add_form() : void {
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

        (new View("add_form"))->show(["title" => $title, "owner" => $owner, "description" => $description, "is_public" => $is_public, "errors" => $errors]);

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
            
            if ($is_public == 1 && User_form_accesses::get_user_access_by_form($form->id)) {
                (new View("confirm_public_form"))->show(["form" => $form]);
                return;
                
            }
        
    
            $form->is_public = $is_public;
            $errors = $form->validate_title();
            if (count($errors) == 0) {
                $form->edit_persist();
            }
        }
    
        (new View("edit_form"))->show(["form" => $form, "errors" => $errors]);

    }

    public function confirm_public_form() : void {
        $form = Form::get_form_by_id(14);
        if (isset($_POST['confirm'])) {
            if ($_POST['confirm'] === 'yes') {
                User_form_accesses::delete($form->id);
                $form->is_public = 1;
                $form->edit_persist();
                $this->redirect("form", "index");

            } elseif ($_POST['confirm'] === 'no') {
                $this->redirect("form", "index");
            }
        }
    }

    public function form() {
        $form = Form::get_form_by_id(14);
        

        if(isset($_POST['down'])) {
            $idx = $_POST['idx'];
            Question::inversion_question($idx, $idx + 1, 14);
            $questions = Question::get_questions_by_id_form(14);
            
            header("Location: form/form#question-$idx");
            exit;
            
        }

        if(isset($_POST['up'])) {
            $idx = $_POST['idx'];
            Question::inversion_question($idx, $idx - 1, 14);
            $questions = Question::get_questions_by_id_form(14);
            
            header("Location: form/form#question-$idx");
            exit;
            
        }

        if (isset($_POST['trash'])) {
            (new View("confirm_delete_question"))->show(["form" => $form]);
        }

        $questions = Question::get_questions_by_id_form(14);
        (new view("form"))->show(["form" => $form, "questions" => $questions]);

        } 
        
        public function confirm_delete_question() : void {
            $form = Form::get_form_by_id(14);
            $questions = Question::get_questions_by_id_form($form->id);
            (new View("confirm_delete_question"))->show(["questions" => $questions]);

        }

   
   

}
