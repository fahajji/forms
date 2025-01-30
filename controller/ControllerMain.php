<?php

require_once 'model/User.php';
require_once 'framework/View.php';
require_once 'framework/Controller.php';
require_once 'model/Role.php';
require_once 'model/User.php';

class ControllerMain extends Controller {

    public function index() : void {
        if($this->user_logged()) {
            $this->redirect("form", "forms");
        } else {
        $this->login();
        }
    }
    
    //gestion de la connexion d'un utilisateur
    public function login() : void {
        $email = '';
        $password = '';
        $errors = [];
        $all_emails = User::get_all_emails();
        sort($all_emails);

        if(isset($_POST['guest'])) {
            $this->log_user(User::get_user_by_email("guest@epfc.eu"));
        }

        if (Configuration::is_dev() && isset($_GET['param1']) && !empty($_GET['param1'])) {
            $id_user = $_GET['param1']; 
            $user = User::get_user_by_id($id_user);
            $this->log_user(User::get_user_by_email($user->email));
        }

        if (isset($_GET['param1']) && !empty($_GET['param1'])) {
            Configuration::is_dev();    
        }
        

        if (isset($_POST['email']) && isset($_POST['password'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $errors = User::validate_login($email, $password);
            if(empty($errors)) {
                $this->log_user(User::get_user_by_email($email));
            }
        }

        (new View("login"))->show(["email" => $email, "password" => $password, "errors" => $errors, "all_emails" => $all_emails]);

    }
    
    //gestion de l'inscription d'un utilisateur
    public function signup() : void {
        $email = '';
        $full_name = '';
        $password = '';
        $password_confirm = '';
        $errors = [];

        if (isset($_POST['email']) && isset($_POST['full_name']) && isset($_POST['password']) && isset($_POST['password_confirm'])) {
            $email = trim($_POST['email']);
            $full_name = trim($_POST['full_name']);
            $password = ($_POST['password']);
            $password_confirm = ($_POST['password_confirm']);
            

            $user = new User($email, $full_name, password_hash($password, PASSWORD_BCRYPT), Role::USER->value);
            $errors = User::unicity_email($email);
            $errors = array_merge($errors, User::unicity_full_name($full_name));
            $errors = array_merge($errors, User::validate_email($user->email));
            $errors = array_merge($errors, User::validate_full_name($user->full_name));
            $errors = array_merge($errors, User::validate_passwords($password, $password_confirm));

            if (count($errors) == 0) {
                $user->persist();
                $this->log_user($user);
            }
        }
        (new View("signup"))->show(["email" => $email, "password" => $password, "full_name" => $full_name, 
                                         "password_confirm" => $password_confirm, "errors" => $errors]);
    }
}