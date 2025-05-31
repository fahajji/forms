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
require_once 'model/Color.php';
require_once 'model/Form_colors.php';
require_once 'utils/UrlHelper.php';



class ControllerForm extends Controller {

    public function index() : void {
        $user = $this->get_user_or_redirect();
        $this->forms();
    }

    public function forms(): void {
        $user = $this->get_user_or_redirect();
        $save_search = '';
        $blue = ''; $green = ''; $red = ''; $yellow = '';

        if (isset($_GET['param1'])) {
            $save_search = $_GET['param1'] ?? '';
            if (!empty($save_search) || $save_search != null) {
                $save_search_decoded = UrlHelper::url_safe_decode($save_search);
                $query = $save_search_decoded['query'];
                $colors = $save_search_decoded['colors'];
                $forms = Form::filtered_form_objects($query, $user);
                if (!empty($colors)) {
                    $forms = Form_colors::get_forms_by_colors($forms, $colors);
                }
                $forms_colors = Form_colors::get_all_forms_with_colors();

                (new View("forms"))->show(["forms" => $forms, "user" => $user, "forms_colors" => $forms_colors,
                    "blue" => $blue, "green" => $green, "red" => $red, "yellow" => $yellow, "save_search" => $save_search]);
                return;
            }
        }

        $forms = ($user->role === "guest")
            ? Form::get_public_forms()
            : Form::get_forms($user->id);

        $forms_colors = Form_colors::get_all_forms_with_colors();

        (new View("forms"))->show(["forms" => $forms, "user" => $user, "forms_colors" => $forms_colors,
            "blue" => $blue, "green" => $green, "red" => $red, "yellow" => $yellow, "save_search" => $save_search]);
    }

    public function search_filter_colors() : void {
        $user = $this->get_user_or_redirect();

        if (isset($_POST['search']) || isset($_POST['colors'])) {
            $query = trim($_POST['search'] ?? '');
            $colors = $_POST['colors'] ?? [];

            $forms = Form::filtered_forms($query, $user);

            if (!empty($colors)) {
                $forms_colors = Form_colors::get_forms_by_colors($forms, $colors);
                $forms = Form::forms_to_assoc($forms_colors, $user);
            }

            $response = [
                'forms' => $forms,
                'encoded' => UrlHelper::url_safe_encode([
                    'query' => $query,
                    'colors' => $colors
                    ])
            ];

            header('Content-Type: application/json');
            echo json_encode($response);
        }
    }


    public function forms_colors(): void {
        $user = $this->get_user_or_redirect();
        $forms = Form::get_public_forms();
        $save_search = '';
        $blue = ''; $green = ''; $red = ''; $yellow = '';
        $colors = [];
        if (isset($_POST['search'])) {
            if (isset($_POST['blue'])) {
                $colors[] = Color::BLUE->value;
                $blue = 1;
            }

            if (isset($_POST['green'])) {
                $colors[] = Color::GREEN->value;
                $green = 1;
            }

            if (isset($_POST['red'])) {
                $colors[] = Color::RED->value;
                $red = 1;
            }

            if (isset($_POST['yellow'])) {
                $colors[] = Color::YELLOW->value;
                $yellow = 1;
            }
        }

        if (empty($colors)) {
            $this->redirect("form", "forms");
        }

        $save_search = URLHelper::url_safe_encode([
            'query' => $save_search,
            'colors' => $colors]);

        $forms = Form_colors::get_forms_by_colors($forms, $colors);
        $forms_colors = Form_colors::get_all_forms_with_colors();
        (new View("forms"))->show(["forms" => $forms, "user" => $user, "forms_colors" => $forms_colors,
            "save_search" => $save_search, "blue" => $blue, "green" => $green, "red" => $red, "yellow" => $yellow]);
    }



    //gestion de l'ajout d'un formulaire
    public function add_form() : void {
        $user = $this->get_user_or_redirect();
        $title = '';
        $description = '';
        $owner = $user->id;
        $is_public = '';
        $form = new Form($title, $owner, $is_public, $description);
        $errors_title = [];
        $error_description = '';
        $action_form = 'add_form';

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

        (new View("add_edit_form"))->show(["form" => $form, "title" => $title, "owner" => $owner, "description" => $description, "is_public" => $is_public,
            "errors_title" => $errors_title, "error_description" =>  $error_description, "action_form" => $action_form]);
    }


    //gestion de l'edit du formulaire
    public function edit_form() : void {
        $user = $this->get_user_or_redirect();
        //Récupère les données du formulaire à éditer
        if(isset($_GET['param1'])) {
            $id_form = $_GET['param1'];
            $save_search = $_GET['param2'] ?? '';
            $form = Form::get_form_by_id($id_form);
            $title = $form->title;
            $description = $form->description;
            $is_public = $form->is_public;
            $errors_title = [];
            $error_description = '';
            $action_form = 'edit_form';
        }

        //Récupère les modification apporter au formulaire
        if (isset($_POST['title']) || isset($_POST['description']) || isset($_POST['is_public'])) {
            $save_search = $_POST["save_search"] ?? '';
            $id_form = $_POST['id_form'];
            $title = $_POST['title'];
            $description = $_POST['description'];
            $action_form = $_POST['action_form'];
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
            $errors_title = $form->validate_title();
            $error_description = $form->validate_description();
            if (empty($errors_title) && empty($error_description)) {
                $form->edit_persist();
                $this->redirect("form", "form", $id_form, $save_search);
            }
        }

        (new View("add_edit_form"))->show(["form" => $form, "title" => $title, "description" => $description,
            "errors_title" => $errors_title, "is_public" => $is_public, "error_description" => $error_description,
            $error_description, "action_form" => $action_form, "save_search" => $save_search]);
    }


    //gestion de la modification du status public ou non d'un formulaire
    public function confirm_public_form() : void {
        $user = $this->get_user_or_redirect();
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

    public function search_forms() : void {
        $user = $this->get_user_or_redirect();
        header("Content-Type: application/json");

        if(isset($_GET['search'])) {
            $query = $_GET['search'];
            $forms = Form::search_forms_by_title_as_json($query);
            echo '{"forms": ' . $forms . '}';
        }
    }

    public function drag_drop() : void {
        $user = $this->get_user_or_redirect();
        if (isset($_POST['order']) && isset($_POST['form_id'])) {
            $question_ids = $_POST['order'];
            $form_id = intval($_POST['form_id']);

            if (!is_array($question_ids)) {
                $question_ids = [$question_ids];
            }

            Question::update_question_order($question_ids, $form_id);

            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            return;
        }
        $this->redirect("form", "form");
    }

    public function up_down_question(): void {
        $user = $this->get_user_or_redirect();
        if (isset($_POST['idx'], $_POST['form_id'], $_POST['direction'])) {
            $idx = intval($_POST['idx']);
            $form_id = intval($_POST['form_id']);
            $direction = $_POST['direction'];

            if ($direction === 'up') {
                Question::inversion_question($idx, $idx - 1, $form_id);
            } elseif ($direction === 'down') {
                Question::inversion_question($idx, $idx + 1, $form_id);
            }

            echo "ok";
            return;
        }

        echo "erreur";
    }

    public function manage() : void {
        $user = $this->get_user_or_redirect();
        if(isset($_GET['param1'])) {
            $id_form = $_GET['param1'];
            $save_search = $_GET['param2'] ?? '';
            $form = Form::get_form_by_id($id_form);
            $questions = Question::get_questions_by_id_form($form->id);

             //Formulaire read-only pour les formulaires faisant l'objet d'au moins une instance
            if(count(Instance::get_instances_by_form($id_form)) > 0) {
                (new view("form_read_only"))->show(["form" => $form, "questions" => $questions, "save_search" => $save_search]);
                return;
            }
            (new view("form"))->show(["form" => $form, "questions" => $questions, "save_search" => $save_search]);
        }

        //gestion du changement d'ordre de l'affichage des questions
        if(isset($_POST['down']) || isset($_POST['up'])) {
            $idx = $_POST['idx'];
            $id_form = $_POST['form'];

            $new_idx = isset($_POST['down']) ? $idx + 1 : $idx - 1;

            Question::inversion_question($idx, $new_idx + 1, $id_form);
            $questions = Question::get_questions_by_id_form($id_form);

            $this->redirect("form", "form", $id_form);

        }
    }

    //gestion de la suppresion d'un formulaire et des dépendances
    public function confirm_delete_form() : void {
        $user = $this->get_user_or_redirect();
        if (isset($_GET["param1"])) {
            $id_form = $_GET["param1"];
            $save_search = $_GET['param2'] ?? '';
            $form_trash = Form::get_form_by_id($id_form);
            (new View("confirm_delete_form"))->show(["id_form" => $id_form, "form_trash" => $form_trash,
                "save_search" => $save_search]);
        }
    }

    public function delete_form() : void {
        $user = $this->get_user_or_redirect();
        if(isset($_POST['delete'])) {
            $id_form = $_POST['form_trash'];
            $save_search = $_POST['save_search'];
            $form_trash = Form::get_form_by_id($id_form);
            $form_trash->delete();
            $this->redirect("form", "forms", $save_search);
        }
    }

        public function back() : void {
            $user = $this->get_user_or_redirect();
            if (isset($_GET["param1"]) && isset($_GET["param2"])) {
            $previous_page = $_GET["param1"];
            $form_id =  $_GET["param2"];
            if ($previous_page === "form/forms") {
                $this->redirect("form", "forms");
            } else {
                $this->redirect("form", "instances", $form_id);
            }
        }
    }

    public function analyze() : void {
        $user = $this->get_user_or_redirect();
        if(isset($_GET['param1'])) {
            $id_form = $_GET['param1'];
            $save_search = $_GET['param2'] ?? '';
            $form = Form::get_form_by_id($id_form);
            $questions = Question::get_questions_by_id_form($id_form);

            (new View("analyze"))->show(["form" => $form, "questions" => $questions, "save_search" => $save_search]);
        }
    }

    public function analyze_question() {
        $user = $this->get_user_or_redirect();
        if(isset($_POST["id_form"]) && isset($_POST["question_stat"])) {
            $id_form = $_POST["id_form"];
            $id_question = $_POST["question_stat"];
            $save_search = $_POST["save_search"] ?? '';
            $question_stat = Question::get_question_by_id($id_question);
            $form = Form::get_form_by_id($id_form);
            $questions = Question::get_questions_by_id_form($id_form);
            $answers = Answer::get_answers_by_question($question_stat->id);

            (new View("analyze"))->show(["question_stat" => $question_stat, "form" => $form, "answers" => $answers,
                "questions" => $questions, "save_search" => $save_search]);
        }
    }

}
