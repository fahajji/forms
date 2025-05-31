<?php

require_once "framework/Model.php";

class User extends Model {
    private int $full_name_min;

    public function __construct(public string $email, public string $full_name, public string $hashed_password, public string $role, public ?int $id = NULL) {
        $this->full_name_min = (int) Configuration::get('full_name_min_length', 3);
    }

    private static function get_password_rules(): array {
        return [
            'min' => (int) Configuration::get('password_min_length', 8),
            'max' => (int) Configuration::get('password_max_length', 16),
            'min_full_name' => (int) Configuration::get('full_name_min_length', 3),
        ];
    }

    public static function get_user_by_email(string $email) : User|false {
        $query = self::execute("SELECT * FROM users WHERE email = :email", ["email" =>$email]);
        $data = $query->fetch();
        if ($query->rowCount() == 0) {
            return false;
        } else {
            return new User($data["email"], $data["full_name"], $data["password"], $data["role"], $data["id"]);
        }

    }

    private static function get_email(string $email) : bool {
        $query = self::execute("SELECT * FROM users WHERE email = :email", ["email" =>$email]);
        if ($query->rowCount() == 0) {
            return false;
        } else {
            return true;
        }
    }



    private static function get_user_by_fullname(string $full_name) : User|false {
        $query = self::execute("SELECT * FROM users where full_name = :full_name", ["full_name" =>$full_name]);
        $data = $query->fetch();
        if ($query->rowCount() == 0) {
            return false;
        } else {
            return new User($data["email"], $data["full_name"], $data["password"], $data["role"], $data["id"]);
        }
    }

    public static function get_user_by_id(int $id) : User|false {
        $query = self::execute("SELECT * FROM users WHERE id = :id", ["id" => $id]);
        if ($query->rowCount() == 0) {
            return false;
        } else {
            $data = $query->fetch();
            return new User($data["email"], $data["full_name"], $data["password"], $data["role"], $data["id"]);
        }
    }


    public static function get_fullname_by_id(int $id) : String|false {
        $query = self::execute("SELECT * FROM users WHERE id = :id", ["id" =>$id]);
        $data = $query->fetch();
        if ($query->rowCount() == 0) {
            return false;
        } else {
            return $data["full_name"];
        }
    }

    public static function get_all_emails() : array {
        $query = self::execute("SELECT * FROM users WHERE role = :role", ["role" => "user"]);
        $data = $query->fetchAll();
        $users = [];
        foreach($data as $row) {
            $users[] = $row["email"];
        }
        return $users;
    }

    public static function get_shareable_users($form_id) : array {
        $query = self::execute("SELECT * FROM users WHERE id NOT IN (SELECT user FROM user_form_accesses WHERE form = :form)",
                                    ["form" => $form_id]);
        $data = $query->fetchAll();
        $users = [];
        foreach($data as $row) {
            $users[] = new User($row["email"], $row["full_name"], $row["password"], $row["role"], $row["id"]);
        }
        return $users;
    }

    public static function validate_current_password(User $user, string $password) : string {
        $error = '';
        if (!self::check_password($password, $user->hashed_password)) {
            $error = "Wrong password. Please try again.";
        } 

        return $error;
    }

    public static function validate_login(string $email, string $password) : array {
        $errors = [];
        $user = self::get_user_by_email($email);
        if($user) {
            if (!self::check_password($password, $user->hashed_password)) {
                $errors[] = "Wrong password. Please try again.";
            } 
        } else {
            $errors[] = "can't find a user with the address mail '$email'. Please sign up.";
        }
        return $errors;
    }

    private static function check_password(string $clear_password, string $hash) : bool {
        return password_verify($clear_password, $hash);
    }

    public function validate_email() : array {
        $errors = [];
        if (!strlen($this->email) > 0) {
            $errors[] = "Email is required.";
        } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Email must be in a valid format.";
        }
        return $errors;
    }

    public static function validate_email_profil($email) : array {
        $errors = [];
        if (!strlen($email) > 0) {
            $errors[] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Email must be in a valid format.";
        }
        return $errors;
    }

    public static function validate_full_name_profil($full_name) : array {
        $errors = [];
        $rules = self::get_password_rules();
        if (strlen($full_name) === 0) {
            $errors[] = "Full Name is required.";
        } if (strlen($full_name) < $rules["min_full_name"]) {
            $errors[] = "The name must be at least 3 characters long.";
        }
        return $errors;
    }

    public static function unicity_email_profil(string $email, User $current_user) : array {
        $errors = [];
        $user = self::get_user_by_email($email);

        if ($user && $user->id != $current_user->id) {
            $errors[] = "This email address already exists.";
        }
        return $errors;
    }


    public static function unicity_full_name_profil($full_name, $current_user) : array {
        $errors = [];
        $user = self::get_user_by_fullname($full_name);
        if ($user && $user->id != $current_user->id) {
            $errors[] = "This full name already exists.";
        }
        return $errors;
    }

    public function validate_full_name() : array {
        $errors = [];
        if (strlen($this->full_name) === 0) {
            $errors[] = "Full Name is required.";
        } if (strlen($this->full_name) < $this->full_name_min) {
            $errors[] = "The name must be at least 3 characters long.";
        } 
        return $errors;
    }

    public function unicity_full_name() : array {
        $errors = [];
        $user = self::get_user_by_fullname($this->full_name);
        if ($user) {
            $errors[] = "This full name already exists.";
        } 
        return $errors; 
    }

    public function unicity_email() : array {
        $errors = [];
        $email = self::get_email($this->email);
        if ($email && $this->email != $email) {
            $errors[] = "This email address already exists.";
        }
        return $errors;
    }


    private static function validate_password(string $password) : array {
        $errors = [];
        $rules = self::get_password_rules();
        if (strlen($password) < $rules['min'] || strlen($password) > $rules['max']) {
            $errors[] = "Password length must be between 8 and 16.";
        } if (!(preg_match("/[A-Z]/", $password) && preg_match("/[a-z]/", $password) && preg_match("/\d/", $password) && preg_match("/\W/", $password))) {
            $errors[] = "The password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.";
        }
        return $errors;
    }


    public static function validate_passwords(string $password, string $password_confirm) : array {
        $errors = User::validate_password($password);
        if ($password != $password_confirm) {
            $errors[] = "You have to enter twice the same password.";
        }
        return $errors;
    }

    public function persist() : User {
        self::execute("INSERT INTO users(email,full_name,password,role) VALUES(:email,:full_name,:password,:role)", ["email"=>$this->email, 
        "full_name"=>$this->full_name, "password"=>$this->hashed_password, "role"=>$this->role]);

        $last_insert = self::get_user_by_id(self::lastInsertId());
        $this->id = $last_insert->id;
        return $this;
    }

    public function update_profile(string $email, string $full_name) : User {
        self::execute("UPDATE users SET email=:email, full_name=:full_name WHERE id=:id", ["email"=>$email,
            "full_name" => $full_name, "id"=> $this->id]);

        $this->email = $email;
        $this->full_name = $full_name;

        return $this;
    }

    public function update_password(string $new_password) : User {
        if(self::get_user_by_email($this->email)) {
            $new_password_hash = password_hash($new_password, PASSWORD_BCRYPT);
            self::execute("UPDATE users SET password=:password WHERE id=:id", ["password"=>$new_password_hash, "id"=> $this->id]);
        }
        return $this;

    }
}