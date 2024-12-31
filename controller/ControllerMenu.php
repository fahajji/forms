<?php


require_once 'framework/Controller.php';

class ControllerMenu extends Controller {

    public function index() : void {
        $this->settings();
        
    }

    public function settings() : void {
        $user = $this-> $this->get_user_or_redirect();
        (new View("settings"))->show([]);
    }

}