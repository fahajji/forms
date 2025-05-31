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

    public function edit_profile() : void {
        $user = $this->get_user_or_redirect();
        $errors_email = [];
        $errors_full_name = [];
        $email = $user->email;
        $full_name = $user->full_name;

        if(isset($_POST['confirm'])) {
            $email = $_POST['email'];
            $full_name = $_POST['full_name'];
            
            $errors_email = User::unicity_email_profil($email, $user);
            $errors_email = array_merge($errors_email, User::validate_email_profil($email));
            $errors_full_name = User::validate_full_name_profil($full_name);
            $errors_full_name = array_merge($errors_full_name, User::unicity_full_name_profil($full_name, $user));

            if(count($errors_email) == 0 && count($errors_full_name) == 0) {
                $user->update_profile($email, $full_name);
                $message_confirmation = 'The profile has been modified successfully.';
                (new View("confirm_edit_profile"))->show(["message_confirmation" => $message_confirmation]);
                return;
            }
    }

        (new View("edit_profile"))->show(["email" => $email, "full_name" => $full_name, "errors_email" => $errors_email, "errors_full_name" => $errors_full_name]);
    }

    public function change_password() : void {
        $user = $this->get_user_or_redirect();
        $errors = [];
        $error_current_password = '';
        $current_password = '';
        $new_password = '';
        $confirm_password = '';

        if(isset($_POST['confirm'])) {
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

            $error_current_password = User::validate_current_password($user,$current_password);
            $errors = array_merge($errors, User::validate_passwords($new_password, $confirm_password));
            if(empty($errors) && empty($error_current_password)) {
                $user->update_password($new_password);
                $message_confirmation = 'The password has been successfully changed.';
                (new View("confirm_edit_profile"))->show(["message_confirmation" => $message_confirmation]);
                die;
            }
        }
        (new View("change_password"))->show(["user"=> $user, "errors" => $errors, "error_current_password" => $error_current_password, 
            "current_password" => $current_password, "new_password" => $new_password, "confirm_password" => $confirm_password]);
    }

}