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
    
    public static function get_instance_by_id(int $instance) : Instance|false {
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

    public static function get_last_instance_by_form(int $id_form) : ?Instance {
        $query = self::execute("SELECT * FROM Instances WHERE form = :form", ["form" => $id_form]);
        $data = $query->fetchAll();
        $instances = [];
        foreach($data as $row) {
            $instances[] = new Instance($row['form'], $row['user'], $row['started'], $row['completed'], $row['id']); 
        }
        return empty($instances) ? null : end($instances);
    }

    public static function get_last_instance_not_completed(int $id_form, int $id_user) : ?Instance {
        $query = self::execute("SELECT * FROM Instances WHERE form = :form AND user = :user AND completed IS NULL", ["form" => $id_form, "user" => $id_user]);
        $data = $query->fetchAll();
        $instances = [];
        foreach($data as $row) {
            $instances[] = new Instance($row['form'], $row['user'], $row['started'], $row['completed'], $row['id']); 
        }
        return empty($instances) ? null : end($instances);
    }

    public function started_in_words() : string {
        $date_started = new DateTime($this->started);
        $currentDate = new DateTime();
        $seconds = abs($currentDate->getTimestamp() - $date_started->getTimestamp());
    
        if ($seconds < 60) {
            return "$seconds seconds ago";
        } elseif ($seconds < 3600) { 
            $minutes = floor($seconds / 60);
            return "$minutes minutes ago";
        } elseif ($seconds < 86400) {
            $hours = floor($seconds / 3600);
            return "$hours hours ago";
        } else {
            $days = floor($seconds / 86400);
            return "$days days ago";
        }
    }

    public function completed_in_words() : string {
        $date_completed = (new DateTime($this->completed));
        $currentDate = new DateTime();
        $seconds = abs($currentDate->getTimestamp() - $date_completed->getTimestamp());
    
        if ($seconds < 60) {
            return "$seconds seconds ago";
        } elseif ($seconds < 3600) { 
            $minutes = floor($seconds / 60);
            return "$minutes minutes ago";
        } elseif ($seconds < 86400) {
            $hours = floor($seconds / 3600);
            return "$hours hours ago";
        } else {
            $days = floor($seconds / 86400);
            return "$days days ago";
        }
    }

    public function delete() : bool {
        $query = self::execute("DELETE FROM Instances WHERE id = :id", ["id" => $this->id]); 
        if($query->rowCount() == 0) {
            return false;
        }

        return true;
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

    public function completed() : Instance {
        $datetime = date("Y-m-d H:i:s");
        self::execute("UPDATE Instances SET completed=:completed WHERE id=:id", 
        ["completed"=> $datetime, "id" => $this->id]);

        $this->completed = $datetime;
        return $this;
    }

    public function persist() : Instance {

        self::execute("INSERT INTO Instances(form,user,started,completed) VALUES(:form,:user,:started,:completed)", ["form"=>$this->form, 
        "user"=>$this->user, "started"=>$this->started, "completed"=>$this->completed]);
        $instance = self::get_instance_by_id(self::lastInsertId());
        $this->id = $instance->id;

        return $this;
    }

    
}