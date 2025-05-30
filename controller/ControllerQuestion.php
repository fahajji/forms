<?php

require_once 'framework/Controller.php';
require_once 'model/Form.php';
require_once 'model/Instance.php';

class ControllerQuestion extends Controller {

    public function index() : void {
        $user = $this->get_user_or_redirect();
    }

    //Gestion de l'ajout d'une question
    public function add_question() : void {
        $user = $this->get_user_or_redirect();
        $title = '';
        $description = '';
        $type ='';
        $required = '';
        $errors_title = '';
        $error_description = '';
        $error_type = '';
        $id_question = '';
        $action_question = 'add_question';
        $save_search = $_POST["save_search"] ?? '';

        //On récupère les données rentrées dans le formulaire par l'utilisateur
        if(isset($_POST['title']) && isset($_POST['description']) && isset($_POST['type'])) {
            $save_search = $_POST["save_search"] ?? '';
            $title = $_POST['title'];
            $description = $_POST['description'];
            $type = $_POST['type'];
            $required = isset($_POST['required']) ? TRUE : FALSE;
            $id_form = $_POST['id_form'];
            $form = Form::get_form_by_id($id_form);
            $idx = $form->get_last_idx() + 1;

            $question = new Question($id_form, $idx, $title, $type, $required, $description);
            $errors_title = $question->validate_title();
            $error_description = $question->validate_description();
            $error_type = $question->validate_type();

            if(empty($errors_title) && (!$error_type) && empty($error_description)) {
                $question->persist();
                $this->redirect("form", "manage", $id_form, $save_search);
            }
        }

        if(isset($_GET["param1"])) {
            $id_form = $_GET["param1"];
            $save_search = $_GET["param2"] ?? '';
            $form = Form::get_form_by_id($id_form);
        }

        (new View("add_edit_question"))->show(["title" => $title, "description" => $description, "id_question" => $id_question,
            "type" => $type, "required" => $required, "errors_title" => $errors_title, "error_description" => $error_description,
            "error_type" => $error_type, "form" => $form, "action_question" => $action_question, "save_search" => $save_search]);
    }

    //Gestion de l'edition d'une question
    public function edit_question() : void {
        $user = $this->get_user_or_redirect();
        $errors_title = '';
        $error_description = '';
        $error_type = '';
        $action_question = 'edit_question';
        $save_search = $_POST["save_search"] ?? '';


        // On récupère les modifications apportées à la question
        if(isset($_POST['title']) || isset($_POST['description']) || isset($_POST['type'])) {
            $save_search = $_POST["save_search"] ?? '';
            $id_question = $_POST['question'];
            $id_form = $_POST['id_form'];
            $title = $_POST['title'];
            $description = $_POST['description'];
            $type = $_POST['type'];
            $required = isset($_POST['required']) ? TRUE : FALSE;

            $question = Question::get_question_by_id($id_question);
            $form = Form::get_form_by_id($id_form);
            $question->title = $title;
            $question->description = $description;
            $question->type = $type;
            $question->required = $required;

            $errors_title = $question->validate_title();
            $error_description = $question->validate_description();
            $error_type = $question->validate_type();

            if(empty($errors_title) && (!$error_type) && empty($error_description)) {
                $question->persist();
                $this->redirect("form", "manage", $id_form, $save_search);
            }
        }

        //On récupère les données de la question depuis view_form
        if(isset($_POST['id_question'])) {
            $id_question = $_POST['id_question'];
            $id_form = $_POST['form'];
            $question = Question::get_question_by_id($id_question);
            $form = Form::get_form_by_id($id_form);
            $title = $question->title;
            $description = $question->description;
            $type = $question->type;
            $required = $question->required;
        }

        (new View("add_edit_question"))->show(["form" => $form, "id_question" => $id_question, "title" => $title,
            "description" => $description, "type" => $type, "required" => $required, "id_form" =>$id_form,
            "errors_title" => $errors_title, "error_description" => $error_description, "error_type" => $error_type,
            "action_question" => $action_question, "save_search" => $save_search]);
    }

    //gestion de la suppression d'une question en JS et PHP
    public function delete_question() : void {
        $user = $this->get_user_or_redirect();

        if (isset($_POST['trash'])) {
            $idx = $_POST['idx'];
            $form = $_POST['form'];
            $save_search = $_POST['save_search'];
            $question_trash = Question::get_question_by_idx_and_form($idx, $form);
            (new View("confirm_delete_question"))->show(["question_trash" => $question_trash, "save_search" => $save_search]);
            return;
        }

        $idx = $_POST['idx'] ?? null;
        $form = $_POST['form'] ?? null;

        if ($idx && $form) {
            $question_trash = Question::get_question_by_idx_and_form($idx, $form);
            if ($question_trash) {
                $question_trash->delete();
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Question introuvable']);
            }
        }
    }

    //gestion de la suppression d'une question d'un formulaire
    public function confirm_delete_question() : void {
        $user = $this->get_user_or_redirect();
        if(isset($_POST['delete'])) {
            $id_question = $_POST['question_trash'];
            $id_form = $_POST['form'];
            $save_search = $_POST["save_search"] ?? '';
            Question::delete_question_by_idx_and_id_form($id_question, $id_form);
            $this->redirect("form", "manage", $id_form, $save_search);
        }
    }

    public function validate_question() {
        $user = $this->get_user_or_redirect();
        header('Content-Type: application/json');

        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid JSON input"]);
            return;
        }

        $title = $data['title'] ?? '';
        $id_form = $data['form_id'] ?? null;
        $id_question = $data['question_id'] ?? null;

        $error_title = Question::validate_title_js($title, $id_question, $id_form);

        $response = [];

        if (!empty($error_title)) {
            $response['titleErrors'] = [$error_title];
        }

        echo json_encode($response);
    }

}