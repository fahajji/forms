<?php

require_once 'model/User.php';
require_once 'framework/View.php';
require_once 'framework/Controller.php';
require_once 'model/Role.php';

class ControllerMain extends Controller {

    public function index() : void {
        if($this->user_logged()) {
            $this->redirect("", "");
        } else {
        $this->signup();
        }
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
            $errors = array_merge($errors, $user->validate_email());
            $errors = array_merge($errors, $user->validate_full_name());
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