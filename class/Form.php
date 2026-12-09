<?php

class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $enctype;
    private $hiddenFields = [];

    public function __construct($action = "", $submit = "Submit Form", $enctype = "")
    {
        $this->action = $action;
        $this->submit = $submit;
        $this->enctype = $enctype;
    }

    public function addHidden($name, $value)
    {
        $this->hiddenFields[$name] = (string) $value;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false, $value = null)
    {
        $allowed = [
            "text", "textarea", "select", "radio", "checkbox",
            "password", "number", "email", "date", "file"
        ];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => (bool) $required,
            "value" => $value
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        $enctypeAttr = $this->enctype !== "" ? ' enctype="' . $this->e($this->enctype) . '"' : "";
        echo '<form action="' . $this->e($this->action) . '" method="POST"' . $enctypeAttr . ' class="oop-form">';

        foreach ($this->hiddenFields as $hName => $hVal) {
            echo '<input type="hidden" name="' . $this->e($hName) . '" value="' . $this->e($hVal) . '">';
        }

        echo '<table class="form-table">';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $req = $field["required"] ? " required" : "";
            $val = $field["value"];

            echo '<tr>';
            echo '<th><label for="field_' . $name . '">' . $this->e($field["label"]) . ($field["required"] ? ' <span class="req">*</span>' : '') . '</label></th>';
            echo '<td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea id="field_' . $name . '" name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($val ?? "") . '</textarea>';
                    break;

                case "select":
                    echo '<select id="field_' . $name . '" name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string) $val === (string) $v) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    echo '<div class="option-group">';
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string) $val === (string) $v) ? " checked" : "";
                        echo '<label class="option-item"><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $checked . $req . '> '
                            . $this->e($label) . '</label>';
                    }
                    echo '</div>';
                    break;

                case "checkbox":
                    echo '<div class="option-group">';
                    $selectedValues = is_array($val) ? array_map('strval', $val) : [];
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string) $v, $selectedValues, true) ? " checked" : "";
                        echo '<label class="option-item"><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $checked . '> '
                            . $this->e($label) . '</label>';
                    }
                    echo '</div>';
                    break;

                case "file":
                    echo '<input id="field_' . $name . '" type="file" name="' . $name . '"' . $req . '>';
                    break;

                case "password":
                    echo '<input id="field_' . $name . '" type="password" name="' . $name . '"' . $req . '>';
                    break;

                default:
                    $valAttr = ($val !== null && $val !== "") ? ' value="' . $this->e($val) . '"' : "";
                    echo '<input id="field_' . $name . '" type="' . $this->e($field["type"]) . '" name="' . $name . '"' . $valAttr . $req . '>';
                    break;
            }

            echo '</td></tr>';
        }

        echo '<tr><th></th><td><button type="submit" class="btn btn-primary">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
