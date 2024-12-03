<?php

require_once 'model/Member.php';
require_once 'framework/View.php';
require_once 'framework/Controller.php';

class ControllerMain extends Controller {
    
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

            $user = new User($email, $full_name, password_hash($password, PASSWORD_BCRYPT));
            $errors = User::validate_unicity($email);
            $errors = array_merge($errors, $user->validate());
            $errors = array_merge($errors, Member::validate_passwords($password, $password_confirm));

            if (count($errors) == 0) {
                $user->persist();
                $this->log_user($user);
            }
        }
        (new View("signup"))->show(["email" => $email, "password" => $password, 
                                         "password_confirm" => $password_confirm, "errors" => $errors]);
    }
}