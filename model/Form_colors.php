<?php

require_once "framework/Model.php";
require_once "Model/Form.php";

class Form_colors extends Model {
    public function __construct(public int $form, public string $color) {

    }

    public static function get_colors_by_id_form($id_form) : array {
        $colors = [];
        $query = self::execute(
            "SELECT * FROM form_colors WHERE form=:form",
            ["form" => $id_form]);
        $data = $query->fetchAll();
        foreach ($data as $row) {
            $colors [] = $row['color'];
        }
        return $colors;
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

    private static function get_forms_id_by_colors($forms, $colors) : array {
        $forms_id = [];
        $forms = json_decode(json_encode($forms));
        foreach ($forms as $form) {
            foreach($colors as $color) {
                $query = self::execute(
                    "SELECT * FROM form_colors WHERE form=:form AND color =:color",
                    ["form" => $form->id, "color" => $color]);
                if ($query->rowCount() > 0) {
                    $forms_id[] = $form->id;
                }
            }
            $forms_id = array_unique($forms_id);
        }
        return $forms_id;
    }

    public static function get_forms_by_colors($forms, $colors): array {
        $filtered_forms = [];
        $forms_id = self::get_forms_id_by_colors($forms, $colors);

        foreach ($forms_id as $form_id) {
            $filtered_forms [] = Form::get_form_by_id($form_id);
        }
        return $filtered_forms;
    }
}