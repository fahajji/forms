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
            $save_search = $_GET['param2'] ?? '';

            $form = Form::get_form_by_id($id_form);
            $users = User::get_shareable_users($id_form);
            $all_accesses = User_form_accesses::get_all_shared_by_form($id_form);
            (new View("manage_shares"))->show(["form" => $form, "users" => $users, "all_accesses" => $all_accesses,
                "save_search" => $save_search]);
        }
    }

        //Gestion du switch et de la suppression d'un partage
        public function manage_shares() : void {
            $user = $this->get_user_or_redirect();
            $id_form = $_POST['id_form'];
            $save_search = $_POST['save_search'];
            if(isset($_POST['switch'])) {
                $id_user = $_POST['switch'];
                User_form_accesses::update($id_user, $id_form);
                $this->redirect("share", "share", $id_form, $save_search);
            }

            if(isset($_POST['remove'])) {
                $id_user = $_POST['remove'];
                User_form_accesses::delete_by_user_and_form($id_user, $id_form);
                $this->redirect("share", "share", $id_form, $save_search);
            }  
        }

        //Gestion de l'ajout d'un partage
        public function add_share() : void {
            $user = $this->get_user_or_redirect();
            $save_search = $_POST['save_search'];
            if(isset($_POST['add'])) {
                $id_user = $_POST['user'];
                $access_type = $_POST['permission'];
                $id_form = $_POST['id_form'];
                User_form_accesses::persist($id_user, $id_form, $access_type);
                $this->redirect("share", "share", $id_form, $save_search);
            }
        }
    }
