<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $value = "")
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name"    => $name,
            "label"   => $label,
            "type"    => $type,
            "options" => $options,
            "value"   => $value
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $val  = $field["value"];
            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4" required>' . $this->e($val) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '">';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$val === (string)$v) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$val === (string)$v) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $checked . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $selectedValues = is_array($val) ? $val : [];
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array($v, $selectedValues) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $checked . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '" required>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="' . $this->e($val) . '" required>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="' . $this->e($val) . '" required>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}