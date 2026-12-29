<?php
class Form {
    private $fields = [];
    public function __construct(private $action = "", private $submit = "Simpan") {}
    public function addField($name, $label, $type = "text", $options = [], $value = "", $required = false) {
        $ok = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "number"];
        if (!in_array($type, $ok, true)) $type = "text";
        $this->fields[] = compact("name", "label", "type", "options", "value", "required");
    }
    private function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
    public function displayForm($hidden = []) {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        foreach ($hidden as $k => $v) echo '<input type="hidden" name="' . $this->e($k) . '" value="' . $this->e($v) . '">';
        foreach ($this->fields as $f) {
            $n = $this->e($f["name"]); $v = $f["value"]; $r = $f["required"] ? " required" : "";
            echo '<p><label>' . $this->e($f["label"]) . '</label>';
            if ($f["type"] === "textarea") {
                echo "<textarea name=\"$n\" rows=\"4\"$r>" . $this->e($v) . '</textarea>';
            } elseif ($f["type"] === "select") {
                echo "<select name=\"$n\"$r>";
                foreach ($f["options"] as $k => $t)
                    echo '<option value="' . $this->e($k) . '"' . ((string)$k === (string)$v ? ' selected' : '') . '>' . $this->e($t) . '</option>';
                echo '</select>';
            } elseif ($f["type"] === "radio" || $f["type"] === "checkbox") {
                $multi = $f["type"] === "checkbox";
                foreach ($f["options"] as $k => $t) {
                    $c = in_array((string)$k, array_map('strval', (array)$v), true) ? ' checked' : '';
                    echo '<span><input type="' . $f["type"] . '" name="' . $n . ($multi ? '[]' : '') . '" value="' . $this->e($k) . '"' . $c . ($multi ? '' : $r) . '> ' . $this->e($t) . '</span> ';
                }
            } else {
                echo '<input type="' . $f["type"] . "\" name=\"$n\" value=\"" . $this->e($v) . "\"$r>";
            }
            echo '</p>';
        }
        echo '<button type="submit">' . $this->e($this->submit) . '</button></form>';
    }
}
