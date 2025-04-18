<?php

require_once 'model/Form.php';
require_once 'model/Access_type.php';



class User_form_accesses extends Model {

    public function __construct(public int $user, public int $form, public string $access_type) {
        
    }

    public static function get_access_type_by_user_and_form(int $id_user, int $id_form) : string|false {
        $query = self::execute("SELECT * FROM user_form_accesses WHERE user=:user AND form=:form", ["user" => $id_user, "form" => $id_form]);
        if ($query->rowCount() == 0) {
            return false;
        } else {
            $row =$query->fetch();
            return $row["access_type"];
        }
      
    }

    public static function get_user_access_by_form(int $id_form) : bool {
        $query = self::execute("SELECT * FROM user_form_accesses WHERE form = :id AND access_type = 'user'", ["id" => $id_form]);
        if ($query->rowCount() >= 1) {
            return true;
        } else {
            return false;
        }
    }

    public static function get_all_shared_by_form(int $id_form) : array {
        $query = self::execute("SELECT * FROM user_form_accesses WHERE form = :form", ["form" => $id_form]);
        $data = $query->fetchAll();
        $all_accesses = [];
        foreach($data as $row) {
            $all_accesses[] = new User_form_accesses($row["user"], $row["form"], $row["access_type"]);
        }
        return $all_accesses;
    }

    private static function get_user_access_by_form_and_user(int $id_form, int $id_user) : User_form_accesses|false {
        $query = self::execute("SELECT * FROM user_form_accesses WHERE form = :form AND user = :user", ["form" => $id_form, "user" => $id_user]);
        if ($query->rowCount() == 0) {
            return false;
        } else {
            $row = $query->fetch();
            return new User_form_accesses($row["user"], $row["form"], $row["access_type"]);
        }
    }

    public static function get_forms_by_user_access($id_user) : array {
        $query = self::execute("SELECT * FROM user_form_accesses WHERE user = :user", ["user" => $id_user]);
        $data = $query->fetchAll();
        $forms = [];
        foreach($data as $row) {
            $forms[] = $row["form"];
        }
        return $forms;

    }


    public static function delete(int $id_form) : bool {
            $query = self::execute('DELETE FROM user_form_accesses WHERE form = :id AND access_type = "user"', ["id" => $id_form]);
            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
           
    }

    public static function delete_by_user_and_form(int $id_user, int $id_form) : void {

        $query = self::execute("DELETE FROM user_form_accesses WHERE user= :user AND form=:form", ["user" => $id_user, "form" => $id_form]);
    }

    public static function persist(int $id_user, int $id_form, string $access_type) : bool {
        $user_access = self::get_user_access_by_form_and_user($id_form, $id_user);
        if(!$user_access) {

            self::execute("INSERT INTO user_form_accesses(user,form,access_type) VALUES(:user,:form,:access_type)", 
            ["user" => $id_user, "form" => $id_form, "access_type" => $access_type]);
            return true;
        }
        return false;     
    }

    public static function update(int $id_user, int $id_form) : void {
        $access_type = self::get_access_type_by_user_and_form($id_user, $id_form);
        if($access_type == Access_type::USER->value) {
            $access_type = Access_type::EDITOR->value;
        } else {
            $access_type = Access_type::USER->value;
        }

        self::execute("UPDATE user_form_accesses SET access_type=:access_type WHERE user=:user AND form=:form", 
            ["access_type" => $access_type, "user" => $id_user, "form" => $id_form]);
    
    }
        
    
}