<?php

require_once 'framework/Controller.php';
require_once 'model/Form.php';
require_once 'model/User_form_accesses.php';

class ControllerShare extends Controller {

    public function index() : void {
        
    }

    //Gestion de l'affichage de la paage de partage
    public function share() : void {
        $user = $this->get_user_or_redirect();
        if(isset($_GET['param1'])) {
            $id_form = $_GET['param1'];
            $form = Form::get_form_by_id($id_form);
            $users = User::get_all_users();
            $all_accesses = User_form_accesses::get_all_shared_by_form($id_form);
            (new View("manage_shares"))->show(["form" => $form, "users" => $users, "all_accesses" => $all_accesses]);
        }
    }

        //Gestion du switch et de la suppression d'un partage
        public function manage_shares() : void {
            $user = $this->get_user_or_redirect();
            if(isset($_POST['switch'])) {
                $id_user = $_POST['switch'];
                $id_form = $_POST['id_form'];
                User_form_accesses::update($id_user, $id_form);
                $this->redirect("share", "share", $id_form);
            }

            if(isset($_POST['remove'])) {
                $id_user = $_POST['remove'];
                $id_form = $_POST['id_form'];
                User_form_accesses::delete_by_user_and_form($id_user, $id_form);
                $this->redirect("share", "share", $id_form);
                
            }  
        }

        //Gestion de l'ajout d'un partage
        public function add_share() : void {
            $user = $this->get_user_or_redirect();
            if(isset($_POST['add'])) {
                $id_user = $_POST['user'];
                $access_type = $_POST['permission'];
                $id_form = $_POST['id_form'];
                User_form_accesses::persist($id_user, $id_form, $access_type);
                $this->redirect("share", "share", $id_form);
            }
        }
    }
