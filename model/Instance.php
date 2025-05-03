<?php

require_once "framework/Model.php";
require_once 'model/Answer.php';

class Instance extends Model {
    public function __construct(public int $form, public int $user, public string $started, public ?string $completed = NULL, public ?int $id = NULL) {
        
    }

    public static function get_instances_by_form(int $form) : array {
        $query = self::execute("SELECT * FROM instances WHERE form = :form", ["form" => $form]);
        $data = $query->fetchAll();
        $instances = [];
        foreach($data as $row) {
            $instances[] = new Instance($row['form'], $row['user'], $row['started'], $row['completed'], $row['id']);
        }

        return $instances;
    }
    
    public static function get_instance_by_id(int $instance) : Instance|false {
        $query = self::execute("SELECT * FROM instances WHERE id = :id", ["id" => $instance]);
        if ($query->rowCount() == 0) {
            return false;
        } else {
            $row = $query->fetch();
            return new Instance($row['form'], $row['user'], $row['started'], $row['completed'], $row['id']);    
        } 
            
    }
    public static function get_instances_submitted_by_form(int $form) : array {
        $query = self::execute("SELECT * FROM instances WHERE form = :form AND completed IS NOT NULL ORDER BY completed DESC", ["form" => $form]);
        $data = $query->fetchAll();
        $instances = [];
        foreach($data as $row) {
            $instances[] = new Instance($row['form'], $row['user'], $row['started'], $row['completed'], $row['id']);
        }

        return $instances;
    }

    public static function get_last_instance_by_form(int $id_form) : ?Instance {
        $query = self::execute("SELECT * FROM instances WHERE form = :form", ["form" => $id_form]);
        $data = $query->fetchAll();
        $instances = [];
        foreach($data as $row) {
            $instances[] = new Instance($row['form'], $row['user'], $row['started'], $row['completed'], $row['id']); 
        }
        return empty($instances) ? null : end($instances);
    }

    public static function get_last_instance_not_completed(int $id_form, int $id_user) : ?Instance {
        $query = self::execute("SELECT * FROM instances WHERE form = :form AND user = :user AND completed IS NULL", ["form" => $id_form, "user" => $id_user]);
        $data = $query->fetchAll();
        $instances = [];
        foreach($data as $row) {
            $instances[] = new Instance($row['form'], $row['user'], $row['started'], $row['completed'], $row['id']); 
        }
        return empty($instances) ? null : end($instances);
    }

    private function formatTimeDifference(?string $date): ?string {
        if (empty($date)) return null;

        $from = new DateTime($date);
        $now = new DateTime();
        $seconds = abs($now->getTimestamp() - $from->getTimestamp());

        return match (true) {
            $seconds < 60    => "$seconds seconds ago",
            $seconds < 3600  => floor($seconds / 60) . " minutes ago",
            $seconds < 86400 => floor($seconds / 3600) . " hours ago",
            default          => floor($seconds / 86400) . " days ago",
        };
    }

    public function started_in_words(): ?string {
        return $this->formatTimeDifference($this->started);
    }

    public function completed_in_words(): ?string {
        return $this->formatTimeDifference($this->completed);
    }


    public function delete() : bool {
        $query = self::execute("DELETE FROM instances WHERE id = :id", ["id" => $this->id]); 
        if($query->rowCount() == 0) {
            return false;
        }

        return true;
    }
    

    public static function delete_instances_by_form(int $form) : bool {
        $data = self::get_instances_by_form($form);
        foreach($data as $row) {
            $query = self::execute("DELETE FROM instances WHERE form = :form", ["form" => $form]);  
            if($query->rowCount() == 0) {
                return false;
            }
        }
        return true;
    }

    public static function delete_selected_instances(array $instances) : bool {
        foreach($instances as $instance) {
            $query = self::execute("DELETE FROM instances WHERE id = :id", ["id" => $instance]);
            
            if($query->rowCount() == 0) {
                return false;
            }
        }   
         return true;  
    }

    public function completed() : Instance {
        $datetime = date("Y-m-d H:i:s");
        self::execute("UPDATE instances SET completed=:completed WHERE id=:id", 
        ["completed"=> $datetime, "id" => $this->id]);

        $this->completed = $datetime;
        return $this;
    }

    public function persist() : Instance {

        self::execute("INSERT INTO instances(form,user,started,completed) VALUES(:form,:user,:started,:completed)", ["form"=>$this->form, 
        "user"=>$this->user, "started"=>$this->started, "completed"=>$this->completed]);
        $instance = self::get_instance_by_id(self::lastInsertId());
        $this->id = $instance->id;

        return $this;
    }

    
}