<?php

require_once 'model/Form.php';


class User_form_accesses extends Model {

    public function __construct(public int $user, public int $form, public string $Access_type) {
        
    }

    public static function get_user_access_by_form(int $id_form) : bool {
        $query = self::execute("SELECT * FROM User_form_accesses WHERE form = :id AND access_type = 'user'", ["id" => $id_form]);
        if ($query->rowCount() >= 1) {
            return true;
        } else {
            return false;
        }
    }

    public static function delete($id_form) : bool {
            $query = self::execute('DELETE FROM User_form_accesses WHERE form = :id AND access_type = "user"', ["id" => $id_form]);
            if ($query->rowCount() > 0) {
                return true;
            } else {
                return false;
            }
           
    }
        
    
}