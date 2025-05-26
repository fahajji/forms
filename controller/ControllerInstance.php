<?php

require_once 'model/Form.php';
require_once 'framework/View.php';
require_once 'framework/Controller.php';
require_once 'model/User.php';
require_once 'model/User_form_accesses.php';
require_once 'model/Question.php';
require_once 'model/Role.php';
require_once 'model/Type_question.php';
require_once 'model/Form.php';

class ControllerInstance extends Controller {

    public function index(): void {
        $user = $this->get_user_or_redirect();
    }

    public function instances() : void {
        $user = $this->get_user_or_redirect();
        $error = '';

        if(isset($_POST['confirm_delete'])) {
            $id_form = ($_POST['form']);
            $save_search = ($_POST['save_search']);
            $form = Form::get_form_by_id($id_form);
            if(!empty($_POST['options'])) {
                $selected_instances = $_POST['options'];

                (new View("confirm_delete_selected_instances"))->show(["form" => $form,
                    "selected_instances" => $selected_instances, "save_search" => $save_search]);
                return;
            }

            if(empty($_POST['options'])) {
                $instances = Instance::get_instances_submitted_by_form($id_form);
                $error = "No instance(s) have been selected";

                (new View("instances"))->show(["form" => $form, "instances" => $instances, "error" => $error]);
                return;
            }
        }

       /* if(isset($_POST['history'])) {
            $id_form = ($_POST['form']);
            $form = Form::get_form_by_id($id_form);
            $instances = Instance::get_instances_submitted_by_form($id_form);
        }*/

        if(isset($_POST['confirm'])) {
            $id_form = ($_POST['form']);
            $form = Form::get_form_by_id($id_form);
            $instances = Instance::get_instances_submitted_by_form($id_form);
            if($_POST['confirm'] === 'delete') {
                $selected_instances = $_POST['selected_instances'];
                $selected_instances_int = array_map('intval', $selected_instances);
                Instance::delete_selected_instances($selected_instances_int);
                $this->redirect("instance", "instances", $id_form);
            }
        }

        (new View("instances"))->show(["form" => $form, "instances" => $instances, "error" => $error,
            "save_search" => $save_search]);
    }

    public function delete_instances() : void {
        if($_POST['delete']) {
            $id_form = ($_POST['form']);
            $save_search = ($_POST['save_search']);
            $selected_instances = $_POST['selected_instances'];
            $selected_instances_int = array_map('intval', $selected_instances);
            Instance::delete_selected_instances($selected_instances_int);
            $this->redirect("instance", "list", $id_form, $save_search);
        }
    }


    public function list() : void {
        if(isset($_GET['param1'])) {
            $error = '';
            $id_form = ($_GET['param1']);
            $save_search = ($_GET['param2']) ?? '';
            $form = Form::get_form_by_id($id_form);
            $instances = Instance::get_instances_submitted_by_form($id_form);

            (new View("instances"))->show(["form" => $form, "instances" => $instances, "error" => $error,
                "save_search" => $save_search]);
        }
    }


    public function open() : void {
        $user = $this->get_user_or_redirect();
        if(isset($_GET['param1'])) {
            $id_form = $_GET['param1'];
            $save_search = $_GET['param2'] ?? '';
            $last_instance = Instance::get_last_instance_by_form($id_form);
            $last_instance_not_completed = Instance::get_last_instance_not_completed($id_form, $user->id);
            $questions = Question::get_questions_by_id_form($id_form);
            if($last_instance_not_completed != NULL) {
                if(!empty($questions)) {
                    $this->redirect("instance", "new_instance", $last_instance_not_completed->id, 1,
                        $save_search);
                }
            }

            if($user->role != Role::GUEST->value && $last_instance->completed != NULL) {
                (new View("confirm_open_instance"))->show(["id_form" => $id_form, "save_search" => $save_search]);
            } else {
                $datetime = date("Y-m-d H:i:s");
                $instance = new Instance($id_form, $user->id, $datetime, NULL);
                $instance->persist();
                $idx = 1;
                $this->redirect("instance", "new_instance", $instance->id, $idx, "save_search", $save_search);
            }
        }
    }

    public function manage () : void {
        $user = $this->get_user_or_redirect();
        if(isset($_GET['param1'])) {
            $id_form = $_GET['param1'];
            $save_search = $_GET['param2'] ?? '';
            $this->redirect("form", "manage", $id_form, $save_search);
        }
    }

    public function view_submission() : void {
        $user = $this->get_user_or_redirect();
        if(isset($_GET['param1'])) {
            $id_form = $_GET['param1'];
            $save_search = $_GET['param2'] ?? '';
            $instance = Instance::get_last_instance_by_form($id_form);
            $previous_page = "forms";
            $this->redirect("instance", "instance", $instance->id, $previous_page, $save_search);
        }
    }

    public function back() : void {
        $user = $this->get_user_or_redirect();

        if(isset($_POST['back'])) {
            $id_instance = $_POST['instance'];
            $save_search = $_POST['save_search'];
            if($user->role == "guest" ) {
                (new View("confirm_cancel_instance"))->show(["id_instance" => $id_instance, "save_search" => $save_search]);
            } else {
                if(isset($_POST['answer'])) {
                    $answer = $_POST['answer'];
                    $id_question = $_POST['question'];
                    $question = Question::get_question_by_id($id_question);
                    $this->save_answer($id_instance, $id_question, $answer, $question);
                }
                $this->redirect("form", "forms", $save_search);
            }
        }
    }

    public function submit_again() : void {
        $user = $this->get_user_or_redirect();
        if(isset($_GET['param1'])) {
            $id_form = $_GET['param1'];
            $save_search = $_GET['param2'] ?? '';
            $datetime = date("Y-m-d H:i:s");
            $instance = new Instance($id_form, $user->id, $datetime, NULL);
            $instance->persist();
            $idx = 1;
            $this->redirect("instance", "new_instance", $instance->id, $idx, $save_search);
        }
    }

    public function edit_instance() : void {
        $user = $this->get_user_or_redirect();
        $save_search = $_POST['save_search'] ?? '';

        if(isset($_POST['back'])) {
            $id_instance = $_POST['instance'];
            if($user->role == "guest" ) {
                (new View("confirm_cancel_instance"))->show(["id_instance" => $id_instance]);
            } else {
                if(isset($_POST['answer'])) {
                    $answer = $_POST['answer'];
                    $id_question = $_POST['question'];
                    $question = Question::get_question_by_id($id_question);
                    $this->save_answer($id_instance, $id_question, $answer, $question);
                }
                $this->redirect("form", "forms");
            }
        }


        if(isset($_POST['next']) || isset($_POST['previous'])) {
            $id_instance = $_POST['instance'];
            $idx = $_POST['idx'];
            if(isset($_POST['answer'])) {
                $answer = $_POST['answer'];
                $id_question = $_POST['question'];
                $question = Question::get_question_by_id($id_question);
                $this->save_answer($id_instance, $id_question, $answer, $question);
            }
            $new_idx = isset($_POST['next']) ? $idx + 1 : $idx - 1;
            $this->redirect("instance", "new_instance", $id_instance, $new_idx, $save_search);
        }

        if(isset($_POST['cancel'])) {
            $id_instance = $_POST['instance'];
            (new View("confirm_cancel_instance"))->show(["id_instance" => $id_instance]);
        }

        if(isset($_POST['confirm_cancel'])) {
            if($_POST['confirm_cancel'] === 'cancel') {
                $id_instance = $_POST['instance'];
                $this->redirect("instance", "new_instance", $id_instance, 1);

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
            if(isset($_POST['answer'])) {
                $answer = $_POST['answer'];
                $id_question = $_POST['question'];
                $question = Question::get_question_by_id($id_question);
                $this->save_answer($id_instance, $id_question, $answer, $question);
            }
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
            $this->redirect("instance", "new_instance", $id_instance, $first_idx_error);
        }

    }

    private function save_answer($id_instance, $id_question, $answer, $question) : void {
        $saved_answer = Answer::get_answer_by_instance_and_question($id_instance, $id_question);
        if($saved_answer) {
            $saved_answer->update_value($answer, $question);
        } else {
            $new_answer = new Answer($id_instance, $id_question, $answer);
            $new_answer->persist($question);
        }
    }

    public function new_instance() : void {
        $user = $this->get_user_or_redirect();
        $error = '';
        if(!empty($_GET["param1"]) && !empty($_GET["param2"])) {
            $id_instance = $_GET["param1"];
            $idx = $_GET["param2"];
            $save_search = $_GET['param3'] ?? '';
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
                "count" => $count, "instance" =>$instance, "error" => $error, "user" => $user, "save_search" => $save_search]);
        }
    }


    public function instance() : void {
        $user = $this->get_user_or_redirect();
        $save_search = '';
        $id_instance = null;
        $previous_page = "instances";
        $order = 1;

        if (!empty($_GET["param1"])) {
            $id_instance = $_GET["param1"];
        }

        if (!empty($_GET["param2"])) {
            if (is_numeric($_GET["param2"])) {
                $order = (int) $_GET["param2"];
            } else {
                $previous_page = $_GET["param2"];
            }
        }

        if (!empty($_GET["param3"])) {
            $save_search = $_GET["param3"];
        }


        $user_logged = $this->get_user_or_redirect();
        $instance = Instance::get_instance_by_id($id_instance);
        $form = Form::get_form_by_id($instance->form);
        $answers = Answer::get_answers_by_instance($id_instance);
        $count = count($answers);
        $answer = $answers[$order - 1];
        $question = Question::get_question_by_id($answer->question);
        $title_question = $question->title;

        (new View("review_instance"))->show(["instance" => $instance, "form" => $form, "answer" => $answer,
            "question" => $question, "count" => $count, "order" => $order, "title_question" => $title_question,
            "user_logged" => $user_logged, "previous_page" => $previous_page, "save_search" => $save_search]);
    }

    private function redirect_instance(int $direction): void {
        if (isset($_GET["param1"], $_GET["param2"], $_GET["param3"])) {
            $id_instance = $_GET["param1"];
            $order = (int)$_GET["param2"] + $direction;
            $previous_page = $_GET["param3"];
            $this->redirect("instance", "instance", $id_instance, $order, $previous_page);
        }
    }
    public function next(): void {
        $user = $this->get_user_or_redirect();
        $this->redirect_instance(+1);
    }
    public function previous(): void {
        $user = $this->get_user_or_redirect();
        $this->redirect_instance(-1);
    }

//gestion de la suppresion des instances d'un formulaire
    public function confirm_delete_instances(): void {
        $user = $this->get_user_or_redirect();
        if (isset($_GET['param1'])) {
            $id_form = $_GET['param1'];
            $save_search = $_GET['param2'] ?? '';
            (new view("confirm_delete_instances"))->show(["id_form" => $id_form, "save_search" => $save_search]);
        }
    }

    public function delete_instance() : void {
        if (isset($_POST['confirm'])) {
            $id_form = $_POST['id_form'];
            $save_search = $_POST['save_search'];
            Instance::delete_instances_by_form($id_form);
            $this->redirect("form", "manage", $id_form, $save_search);
        }
    }


}