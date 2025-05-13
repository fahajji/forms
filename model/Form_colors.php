<?php

require_once "framework/Model.php";
require_once "Model/Form.php";

class Form_colors extends Model {
    public function __construct(public int $form, public string $color) {

    }
    public static function get_all_forms_with_colors() : array {
        $query = self::execute("SELECT * FROM form_colors", []);

        $data = $query->fetchAll();
        $forms = [];
        foreach ($data as $row) {
            $forms[] = new Form_colors($row['form'], $row['color']);
        }
        return $forms;
    }

    private static function get_forms_id_by_colors($colors) : array {
        $forms_id = [];
        foreach($colors as $color) {
            $query = self::execute("SELECT * FROM form_colors WHERE color=:color", ["color" => $color]);
            $data = $query->fetchAll();
            foreach($data as $row) {
                $forms_id[] = $row['form'];
            }

            return $forms_id;
        }

    }

    public static function get_forms_by_colors($colors) : array {
        $forms = [];
        $forms_id = self::get_forms_id_by_colors($colors);
        foreach($forms_id as $form_id) {
            $forms[] = Form::get_form_by_id($form_id);
        }
        return $forms;
    }
}