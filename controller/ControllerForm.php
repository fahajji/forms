<?php

require_once 'model/Form.php';
require_once 'framework/View.php';
require_once 'framework/Controller.php';
require_once 'model/User.php';
require_once 'model/User_form_accesses.php';
require_once 'model/Question.php';
require_once 'model/Role.php';
require_once 'model/Type_question.php';



class ControllerForm extends Controller {

    public function index() : void {
        $this->forms();
    }

    public function forms() : void {
        $user = $this->get_user_or_redirect();
        if($user->role == "guest") {
            $forms = Form::get_public_forms();
        } else {
            $forms = Form::get_forms($user->id);
            
        }

        usort($forms, fn($a, $b) => strcmp(strtolower($a->title), strtolower($b->title)));
        (new View("forms"))->show(["forms" => $forms, "user" => $user]);
    }

    //gestion de l'ajout d'un formulaire 
    public function add_form() : void {
        $user = $this->get_user_or_redirect();
        $title = '';
        $description = '';
        $owner = $user->id;
        $is_public = '';
        $errors_title = [];
        $error_description = '';

        if(isset($_POST['title']) && isset($_POST['description'])) {
            $title = $_POST['title'];
            $description = $_POST['description'];
            $is_public = isset($_POST['is_public']) ? TRUE : FALSE;

            $form = new Form($title, $owner, $is_public, $description);
            $errors_title = $form->validate_title();
            $error_description = $form->validate_description();

            if (count($errors_title) == 0 && empty($error_description)) {
                $form->persist();
                $this->redirect("form", "forms");
            }
        }

        (new View("add_form"))->show(["title" => $title, "owner" => $owner, "description" => $description, "is_public" => $is_public, 
            "errors_title" => $errors_title, "error_description" =>  $error_description]);

    }

    public function add_question() : void {
        $title = '';
        $description = '';
        $type ='';
        $required = '';
        $errors_title = '';
        $error_type = '';

        if(isset($_POST['title']) && isset($_POST['description']) && isset($_POST['type'])) {
            $title = $_POST['title'];
            $description = $_POST['description'];
            $type = $_POST['type'];
            $required = isset($_POST['required']) ? TRUE : FALSE;
            $id_form = $_POST['id_form'];
            $form = Form::get_form_by_id($id_form);
            $idx = $form->get_last_idx() + 1;
            
            $question = new Question($id_form, $idx, $title, $type, $required, $description);
            $errors_title = $question->validate_title();
            $error_type = $question->validate_type();

            if(empty($errors_title) && !$error_type) {
                $question->persist();
                $this->redirect("form", "form", $id_form);
            }
        }

        if(isset($_POST['id_form'])) {
            $id_form = $_POST['id_form'];
            $form = Form::get_form_by_id($id_form);
            if(empty(Instance::get_instances_by_form($id_form))) {
                (new View("add_question"))->show(["title" => $title, "description" => $description, "type" => $type, "required" => $required, 
            "errors_title" => $errors_title, "error_type" => $error_type, "form" => $form]);
            }
        }   
    }
    
    public function edit_question() : void {
        $errors_title ='';
        $error_type = '';
            if(isset($_POST['title']) || isset($_POST['description']) || isset($_POST['type'])) {
                $id_question = $_POST['id_question'];
                $id_form = $_POST['form'];
                $title = $_POST['title'];
                $description = $_POST['description'];
                $type = $_POST['type'];
                $required = isset($_POST['required']) ? TRUE : FALSE;

                $question = Question::get_question_by_id($id_question);
                $question->title = $title;
                $question->description = $description;
                $question->type = $type;
                $question->required = $required;

                $errors_title = $question->validate_title();
                $error_type = $question->validate_type();

                if(empty($errors_title) && !$error_type) {
                    $question->persist();
                    $this->redirect("form", "form", $id_form);
                }
            }

            if(isset($_POST['id_question'])) {
                $id_question = $_POST['id_question'];
                $id_form = $_POST['form'];
                $question = Question::get_question_by_id($id_question);

            (new View("edit_question"))->show(["question" => $question, "form" =>$id_form, "errors_title" => $errors_title, "error_type" => $error_type]);
        }
}

    //gestion de l'edit du formulaire
    public function edit_form() : void {
        $errors = [];
        //Récupère les données du formulaire à éditer
        if(isset($_POST['id_form'])) {
            $id_form = $_POST['id_form'];
            $form = Form::get_form_by_id($id_form);
            $error_title = '';
            $error_description = '';
        
            //Récupère les modification apporter au formulaire 
            if (isset($_POST['title']) || isset($_POST['description']) || isset($_POST['is_public'])) {
                $id_form = $_POST['id_form'];
                $title = $_POST['title'];
                $description = $_POST['description'];
                $is_public = isset($_POST['is_public']) ? 1 : 0;  

                $form = Form::get_form_by_id($id_form);
                $form->title = $title;
                $form->description = $description;
                
                //vérifie si le formulaire est public et s'il a un partage de type 'user'
                if($is_public == 1 && User_form_accesses::get_user_access_by_form($form->id)) {
                    (new View("confirm_public_form"))->show(["form" => $form]);
                    return;
                    
                }
            
                $form->is_public = $is_public;
                $error_title = $form->validate_title();
                $error_description = $form->validate_description();
                if (empty($error_title) && empty($error_description)) {
                    $form->edit_persist();
                    $this->redirect("form", "form", $id_form);

                }
            }

            (new View("edit_form"))->show(["form" => $form, "errors" => $errors,  "error_title" => $error_title, 
                "error_description" =>  $error_description]);
         
        }
    }

    //gestion de la modification du status public ou non d'un formulaire
    public function confirm_public_form() : void {
        //Affiche une page de confirmation si le formulaire est rendu public
        if (isset($_POST['is_public'])) {
            $is_public = $_POST['is_public'] ? 1 : 0;
            $id_form = $_POST['id_form'];
            $form = Form::get_form_by_id($id_form);
            if($is_public == 1) {
                (new View("confirm_public_form"))->show(["form" => $form]);
                die;
            // Sinon la modification est enregistrée
            } else {
                $form = Form::get_form_by_id($id_form);
                $form->is_public = 0;
                $form->edit_persist();
                $this->redirect("form", "form", $id_form);
                
            }
        }
    
        //gestion de la page de confirmation 
        if (isset($_POST['confirm'])) {
            $id_form = $_POST['id_form'];
            if ($_POST['confirm'] === 'yes') {
                $form = Form::get_form_by_id($id_form);
                User_form_accesses::delete($form->id);
                $form->is_public = 1;
                $form->edit_persist();
                $this->redirect("form", "form", $id_form);
            } 
            
            if ($_POST['confirm'] === 'no') {
                $this->redirect("form", "form", $id_form);
            }
        }
    }

    public function form() {

        if(isset($_GET['param1'])) {
            $id_form = $_GET['param1'];
            $form = Form::get_form_by_id($id_form);
            $questions = Question::get_questions_by_id_form($form->id);
            
             //Formulaire read-only pour les formulaires faisant l'objet d'au moins une instance
            if(count(Instance::get_instances_by_form($id_form)) > 0) {
                (new view("form_read_only"))->show(["form" => $form, "questions" => $questions]);
                return;
            }
            (new view("form"))->show(["form" => $form, "questions" => $questions]);
        }

        //gestion du changement d'ordre de l'affichage des questions
        if(isset($_POST['down'])) {
            $idx = $_POST['idx'];
            $id_form = $_POST['form'];
            
            Question::inversion_question($idx, $idx + 1, $id_form);
            $questions = Question::get_questions_by_id_form($id_form);
            
            $this->redirect("form", "form", $id_form);
            
        }

        if(isset($_POST['up'])) {
            $idx = $_POST['idx'];
            $id_form = $_POST['form'];
            Question::inversion_question($idx, $idx - 1, $id_form);
            $questions = Question::get_questions_by_id_form($id_form);
            
            $this->redirect("form", "form", $id_form);
            
        }
        //gestion de l'affichage de la fenête de confirmation de la suppression de la question
        if (isset($_POST['trash'])) {
            $idx = $_POST['idx'];
            $form = $_POST['form'];
            $question_trash = Question::get_question_by_idx_and_form($idx, $form);
            (new View("confirm_delete_question"))->show(["question_trash" => $question_trash]);
            return;
        }

    } 

    //gestion de la suppression d'une question d'un formulaire
    public function confirm_delete_question() : void {
        if(isset($_POST['confirm'])) {
            $id_question = $_POST['question_trash'];
                $id_form = $_POST['form'];
            if ($_POST['confirm'] === 'delete') {
                Question::delete_question($id_question, $id_form);
                $this->redirect("form", "form", $id_form);  
            } 
            
            if($_POST['confirm'] === "cancel") {
                $this->redirect("form", "form", $id_form);
            }
        }
    }

    //gestion de la suppresion des instances d'un formulaire 
    public function confirm_delete_instances() : void {
        if (isset($_POST['delete_instances'])) {
            $id_form = $_POST['form'];
            (new view("confirm_delete_instances"))->show(["id_form" => $id_form]);
            return;
        }

        if (isset($_POST['confirm'])) {
            if ($_POST['confirm'] == 'yes') {
                $id_form = $_POST['form'];
                Instance::delete_instances_by_form($id_form);
                $this->redirect("form", "form", $id_form);

            } if($_POST['confirm'] == 'no') {
                $id_form = $_POST['form'];
                $this->redirect("form", "form", $id_form);
            }
        }
    }

    //gestion de la suppresion d'un formulaire et des dépendances 
    public function confirm_delete_form() : void {
        if (isset($_POST['trash'])) {
            $id_form = $_POST['form'];
            $form_trash = Form::get_form_by_id($id_form);
            (new View("confirm_delete_form"))->show(["id_form" => $id_form, "form_trash" => $form_trash]);
            return;
        }

        if(isset($_POST['confirm'])) {
            if ($_POST['confirm'] === 'delete') {
                $id_form = $_POST['form_trash'];
                $form_trash = Form::get_form_by_id($id_form);
                $form_trash->delete();
                $this->redirect("form", "forms");
                
            } if($_POST['confirm'] === "cancel") {
                $id_form = $_POST['form_trash'];
                $this->redirect("form", "form", $id_form);
            }
        }
    }

    public function instances() : void {  
        $error = '';
        if(isset($_POST['confirm_delete'])) {
            $id_form = ($_POST['form']);
            $form = Form::get_form_by_id($id_form);
                if(!empty($_POST['options'])) {
                    $selected_instances = $_POST['options'];

                    (new View("confirm_delete_selected_instances"))->show(["form" => $form, "selected_instances" => $selected_instances]);
                    die;
                }
                
                if(empty($_POST['options'])) {
                    $instances = Instance::get_instances_submitted_by_form($id_form);
                    $error = "No instance(s) have been selected";
    
                    (new View("instances"))->show(["form" => $form, "instances" => $instances, "error" => $error]);
                    die;
                } 
        }

        if (isset($_GET["param1"]) && $_GET["param1"] !== "") {
            $id_instance = ($_GET["param1"]);
            $instance = Instance::get_instance_by_id($id_instance);
            $form = Form::get_form_by_id($instance->form);
            $instances = Instance::get_instances_submitted_by_form($form->id);
        }

        if(isset($_POST['history'])) {
            $id_form = ($_POST['form']);
            $form = Form::get_form_by_id($id_form);
            $instances = Instance::get_instances_submitted_by_form($id_form);
        }

        if(isset($_POST['confirm'])) {
            $id_form = ($_POST['form']);
            $form = Form::get_form_by_id($id_form);
            $instances = Instance::get_instances_submitted_by_form($id_form);
            if($_POST['confirm'] === 'delete') {
            $selected_instances = $_POST['selected_instances'];
            $selected_instances_int = array_map('intval', $selected_instances);
            Instance::delete_selected_instances($selected_instances_int);
            
            }

            if(isset($_POST['confirm']) === 'cancel') { 
                if($_POST['confirm'] === 'cancel');
                $this->redirect("form", "instances");    
            }
    
        }   
        
        
        (new View("instances"))->show(["form" => $form, "instances" => $instances, "error" => $error]);
        
    
    }

    public function edit_instance() : void {
        $user = $this->get_user_or_redirect();

        if(isset($_POST['back'])) {
            if($user->role == "guest" ) {
                $id_instance = $_POST['instance'];
                (new View("confirm_cancel_instance"))->show(["id_instance" => $id_instance]);
            } else {
                $this->redirect("form", "forms");
            }  
        }

        if(isset($_POST['manage'])) {
            $id_form = $_POST['id_form'];
            $this->redirect("form", "form", $id_form);
        }

        if(isset($_POST['open'])) {
            $id_form = $_POST['id_form'];
            $last_instance = Instance::get_last_instance_by_form($id_form);
            $last_instance_not_completed = Instance::get_last_instance_not_completed($id_form, $user->id);
            $questions =Question::get_questions_by_id_form($id_form);
            if($last_instance_not_completed != NULL) {
                if(!empty($questions)) {
                    $this->redirect("form", "new_instance", $last_instance_not_completed->id, 1);
                }    
            }
            
            if($user->role != Role::GUEST->value && $last_instance->completed != NULL) {
                (new View("confirm_open_instance"))->show(["id_form" => $id_form]);
            } else {
                $datetime = date("Y-m-d H:i:s");
                $instance = new Instance($id_form, $user->id, $datetime, NULL);
                $instance->persist();
                $idx = 1;
                $this->redirect("form", "new_instance", $instance->id, $idx);
            }
        }

        if(isset($_POST['confirm'])) {
            $id_form = $_POST['id_form'];
            if($_POST['confirm'] === 'submit') {
                $datetime = date("Y-m-d H:i:s");
                $instance = new Instance($id_form, $user->id, $datetime, NULL);
                $instance->persist();
                $idx = 1;
                var_dump($idx);
                $this->redirect("form", "new_instance", $instance->id, $idx);
            }

            if($_POST['confirm'] === 'view') {
                $instance = Instance::get_last_instance_by_form($id_form);
                $this->redirect("form", "instance", $instance->id);
            }

            if($_POST['confirm'] === 'no') {
                $this->redirect("form", "forms");
            }
        }
        
        if(isset($_POST['next'])) {
            $id_instance = $_POST['instance'];
            $idx = $_POST['idx'];
            if(isset($_POST['answer'])) {
                $answer = $_POST['answer'];
                $id_question = $_POST['question'];
                $question = Question::get_question_by_id($id_question);
                $saved_answer = Answer::get_answer_by_instance_and_question($id_instance, $id_question); 
                if($saved_answer) {
                    $saved_answer->update_value($answer, $question);
                } else {
                    $new_answer = new Answer($id_instance, $id_question, $answer);
                    $new_answer->persist($question);
                }
            }
            $this->redirect("form", "new_instance", $id_instance, $idx + 1);
        }

        if(isset($_POST['previous'])) {
            $id_instance = $_POST['instance'];
            $idx = $_POST['idx'];
            if(isset($_POST['answer'])) {
                $answer = $_POST['answer'];
                $id_question = $_POST['question'];
                $question = Question::get_question_by_id($id_question);
                $saved_answer = Answer::get_answer_by_instance_and_question($id_instance, $id_question);
                if($saved_answer) {
                    $saved_answer->update_value($answer, $question);
                } else {
                    $new_answer = new Answer($id_instance, $id_question, $answer);
                    $new_answer->persist($question);
                }
            }
            $this->redirect("form", "new_instance", $id_instance, $idx - 1);
        }

        if(isset($_POST['cancel'])) {
            $id_instance = $_POST['instance'];
            (new View("confirm_cancel_instance"))->show(["id_instance" => $id_instance]);
        }

        if(isset($_POST['confirm_cancel'])) {
            if($_POST['confirm_cancel'] === 'cancel') {
                $id_instance = $_POST['instance'];
                $this->redirect("form", "new_instance", $id_instance, 1);

            }

            if($_POST['confirm_cancel'] === 'delete') {
                $id_instance = $_POST['instance'];
                $instance = Instance::get_instance_by_id($id_instance);
                $instance->delete();
                $this->redirect("form", "forms");
            }
        }

        if(isset($_POST['save'])) {
            $id_instance = $_POST['instance'];
            $instance = Instance::get_instance_by_id($id_instance);
            $first_idx_error = Answer::get_idx_error_in_instance($id_instance);
            
            if($first_idx_error != null) {
                (new View("confirm_errors_submitting"))->show(["first_idx_error" => $first_idx_error, "id_instance" => $id_instance]);    
            } else {
                (new View("confirm_successfully_submitted"))->show(["id_instance" => $id_instance]);
            }
        }

        if(isset($_POST['ok_successfully'])) {
            $id_instance = $_POST['instance'];
            $instance = Instance::get_instance_by_id($id_instance);
            $instance->completed();
            error_log("Redirection vers form/forms");
            $this->redirect("form", "forms");
        }

        if(isset($_POST['ok_error'])) {
            $id_instance = $_POST['instance'];
            $first_idx_error = $_POST['idx_error'];
            $this->redirect("form", "new_instance", $id_instance, $first_idx_error);
        }

    }

    public function new_instance() : void {
        $user = $this->get_user_or_redirect();           
        $error = '';
        if(!empty($_GET["param1"]) && !empty($_GET["param2"])) {
            $id_instance = $_GET["param1"];
            $idx = $_GET["param2"];
            $instance = Instance::get_instance_by_id($id_instance);
            $form = Form::get_form_by_id($instance->form);
            $questions = Question::get_questions_by_id_form($form->id);
            $question = $questions[$idx - 1];
            $count = count($questions);
            $answer = Answer::get_answer_by_instance_and_question($id_instance, $question->id);
            if($answer) {
                $error = Answer::errors_answers($question->id, $answer->value);
            }
            
            
            (new View("new_instance"))->show(["form" => $form, "answer" => $answer, "question" => $question, "idx" => $idx, 
            "count" => $count, "instance" =>$instance, "error" => $error, "user" => $user]);
        }
    }


    public function instance() : void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    
        if (!isset($_SESSION['original_url']) && isset($_SERVER['HTTP_REFERER']) 
            && !empty($_SERVER['HTTP_REFERER']) 
            && ($_SERVER['HTTP_REFERER'] === "http://localhost/prwb_2425_g03/form/instances" 
            || $_SERVER['HTTP_REFERER'] === "http://localhost/prwb_2425_g03/form/edit_instance")) {

            $_SESSION['original_url'] = $_SERVER['HTTP_REFERER'];
        }
    
        $previous_url = $_SESSION['original_url'] ?? "index.php";
    
        if (isset($_GET["param1"]) && $_GET["param1"] !== "") {
            $id_instance = $_GET["param1"];
            $order = 1;
        }
    
        if (isset($_POST['next'])) {
            $id_instance = $_POST['instance'];
            $order = $_POST['order'];
        }
    
        if (isset($_POST['previous'])) {
            $id_instance = $_POST['instance'];
            $order = $_POST['order'];
        }
    
        if (isset($_POST['back'])) {
            $id_instance = $_POST['instance'];
            $previous_url = $_SESSION['original_url'] ?? "index.php";
    
            unset($_SESSION['original_url']);
    
            if (strpos($previous_url, "form/edit_instance") !== false) {
                $this->redirect("form", "forms");
            } elseif (strpos($previous_url, "form/instances") !== false) {
                $this->redirect("form", "instances", $id_instance);
                exit;
            } else {
                header("Location: " . $previous_url);
                exit;
            }
        }
    
        $user_logged = $this->get_user_or_redirect();
        $instance = Instance::get_instance_by_id($id_instance);
        $form = Form::get_form_by_id($instance->form);
        $answers = Answer::get_answers_by_instance($id_instance);
        $count = count($answers);
        $answer = $answers[$order - 1];
        $question = Question::get_question_by_id($answer->question);
        $title_question = $question->title;
    
        (new View("review_instance"))->show(["instance" => $instance, "form" => $form, "answer" => $answer, "question" => $question,
            "count" => $count, "order" => $order, "title_question" => $title_question, "user_logged" => $user_logged,
            "previous_url" => $previous_url]);
    }
    
    
    
    public function share() : void {
        if(isset($_GET['param1'])) {
            $id_form = $_GET['param1'];
            $form = Form::get_form_by_id($id_form);
            $users = User::get_all_users();
            $all_accesses = User_form_accesses::get_all_shared_by_form($id_form);     
            (new View("manage_shares"))->show(["form" => $form, "users" => $users, "all_accesses" => $all_accesses]);
        }
        
    }

    public function manage_shares() : void {
        if(isset($_POST['switch'])) {
            $id_user = $_POST['switch'];
            $id_form = $_POST['id_form'];
            User_form_accesses::update($id_user, $id_form);
            $this->redirect("form", "share", $id_form);
        }

        if(isset($_POST['remove'])) {
            $id_user = $_POST['remove'];
            $id_form = $_POST['id_form'];
            User_form_accesses::delete_by_user_and_form($id_user, $id_form);
            $this->redirect("form", "share", $id_form);
            
        }  
    }

    public function add_share() : void {
        if(isset($_POST['add'])) {
            $id_user = $_POST['user'];
            $access_type = $_POST['permission'];
            $id_form = $_POST['id_form'];
            User_form_accesses::persist($id_user, $id_form, $access_type);
            $this->redirect("form", "share", $id_form);
        }
    }

    public function analyze() : void {
        if(isset($_POST['question_stat'])) {
            $id_question = $_POST['question_stat'];
            $id_form = $_POST['id_form'];
            $question_stat = Question::get_question_by_id($id_question);
            $form = Form::get_form_by_id($id_form);
            $questions = Question::get_questions_by_id_form($id_form);
            $answers = Answer::get_answers_by_question($question_stat->id); 
            
            (new View("analyze"))->show(["question_stat" => $question_stat, "form" => $form, "answers" => $answers, "questions" => $questions]);
            return;
        }
        
        if(isset($_POST['form'])) {
            $id_form = $_POST['form'];
            $form = Form::get_form_by_id($id_form);
            $questions = Question::get_questions_by_id_form($id_form);

            (new View("analyze"))->show(["form" => $form, "questions" => $questions]);
        }  
        
    }

   
   

}
