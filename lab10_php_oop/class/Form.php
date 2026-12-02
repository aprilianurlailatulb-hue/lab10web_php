<?php
/**
 * Class Form - membangun form HTML secara dinamis.
 * Tipe field: text, textarea, select, radio, checkbox, password, date, email.
 */
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $attr: required (bool), default (nilai awal), placeholder (teks opsi kosong pada select)
     */
    public function addField($name, $label, $type = "text", $options = [], $attr = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options, "attr" => $attr
        ];
    }

    public function setValues(array $values) { $this->values = $values; }
    public function setErrors(array $errors) { $this->errors = $errors; }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function value($field)
    {
        $n = $field["name"];
        if (array_key_exists($n, $this->values)) return $this->values[$n];
        return $field["attr"]["default"] ?? "";
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table class="form-table">';
        foreach ($this->fields as $field) {
            $name  = $this->e($field["name"]);
            $val   = $this->value($field);
            $req   = !empty($field["attr"]["required"]) ? ' required' : '';
            $star  = $req ? ' *' : '';
            echo '<tr><td><label>' . $this->e($field["label"]) . $star . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4" cols="40"' . $req . '>'
                        . $this->e($val) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    if (isset($field["attr"]["placeholder"]) || $req) {
                        echo '<option value="">' . $this->e($field["attr"]["placeholder"] ?? "-- Pilih --") . '</option>';
                    }
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$val === (string)$v) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$val === (string)$v) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"'
                            . $chk . $req . '> ' . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $checked = is_array($val) ? $val : array_filter(explode(",", (string)$val), 'strlen');
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, array_map('strval', $checked), true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"'
                            . $chk . '> ' . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;
                case "date":
                    echo '<input type="date" name="' . $name . '" value="' . $this->e($val) . '"' . $req . '>';
                    break;
                case "email":
                    echo '<input type="email" name="' . $name . '" value="' . $this->e($val) . '"' . $req . '>';
                    break;
                default:
                    echo '<input type="text" name="' . $name . '" value="' . $this->e($val) . '"' . $req . '>';
            }
            if (!empty($this->errors[$field["name"]])) {
                echo '<span class="err">' . $this->e($this->errors[$field["name"]]) . '</span>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit" class="btn">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
