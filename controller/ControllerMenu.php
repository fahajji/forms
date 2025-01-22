<?php


require_once 'framework/Controller.php';
require_once 'model/User.php';

class ControllerMenu extends Controller {

    public function index() : void {
        $this->settings();
        
    }

    public function settings() : void {
        $user = $this->get_user_or_redirect();
        (new View("settings"))->show(["user" => $user]);
    }

    public function change_password() : void {
        $user = $this->get_user_or_redirect();
        $errors = [];
        $error_current_password = '';
        if(isset($_POST['confirm'])) {
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

            $error_current_password = User::validate_current_password($user,$current_password);
            $errors = array_merge($errors, User::validate_passwords($new_password, $confirm_password));
            if(empty($errors) && empty($error_current_password)) {
                $new_password_hash = password_hash($new_password, PASSWORD_BCRYPT);
                $user->update_password($new_password_hash);
                (new View("confirm_password_changed"))->show([]);
                die;
            }
        }
        (new View("change_password"))->show(["user"=> $user, "errors" => $errors, "error_current_password" => $error_current_password]);
    }

}