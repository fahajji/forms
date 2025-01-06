<?php

require_once "framework/Model.php";
require_once 'model/Answer.php';

class Instance extends Model {
    public function __construct(public int $form, public int $user, public string $started, public ?string $completed = NULL, public ?int $id = NULL) {
        
    }

    public static function get_instances_by_form(int $form) : array {
        $query = self::execute("SELECT * FROM Instances WHERE form = :form", ["form" => $form]);
        $data = $query->fetchAll();
        $instances = [];
        foreach($data as $row) {
            $instances[] = new Instance($row['form'], $row['user'], $row['started'], $row['completed'], $row['id']);
        }

        return $instances;
    }
    
    public static function get_instances_by_id(int $instance) : Instance|false {
        $query = self::execute("SELECT * FROM Instances WHERE id = :id", ["id" => $instance]);
        if ($query->rowCount() == 0) {
            return false;
        } else {
            $row = $query->fetch();
            return new Instance($row['form'], $row['user'], $row['started'], $row['completed'], $row['id']);    
        } 
            
    }
    public static function get_instances_submitted_by_form(int $form) : array {
        $query = self::execute("SELECT * FROM Instances WHERE form = :form AND completed IS NOT NULL ORDER BY completed DESC", ["form" => $form]);
        $data = $query->fetchAll();
        $instances = [];
        foreach($data as $row) {
            $instances[] = new Instance($row['form'], $row['user'], $row['started'], $row['completed'], $row['id']);
        }

        return $instances;
    }

    public static function get_last_instance_by_form(int $form) : Instance|false {
        $query = self::execute("SELECT * FROM Instances WHERE form = :form", ["form" => $form]);
        if ($query->rowCount() == 0) {
            return false;
        } else {
            $data = $query->fetchAll();
            $instances = [];
            foreach($data as $row) {
                $instances[] = new Instance($row['form'], $row['user'], $row['started'], $row['completed'], $row['id']);
            }
        }
        return $instances[count($instances) - 1];
    }

    public static function delete_instances_by_form(int $form) : bool {
        $data = self::get_instances_by_form($form);
        foreach($data as $row) {
            $query = self::execute("DELETE FROM Instances WHERE form = :form", ["form" => $form]);  
            if($query->rowCount() == 0) {
                return false;
            }
        }
        return true;
    }

    public static function delete_selected_instances(array $instances) : bool {
        foreach($instances as $instance) {
            $query = self::execute("DELETE FROM Instances WHERE id = :id", ["id" => $instance]);
            
            if($query->rowCount() == 0) {
                return false;
            }
        }   
         return true;  
    }

    
}