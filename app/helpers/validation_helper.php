<?php
// app/helpers/validation_helper.php

class Validator {
    private $errors = [];

    public function validate($data, $rules) {
        foreach ($rules as $field => $ruleset) {
            $value = $data[$field] ?? null;
            $rule_array = explode('|', $ruleset);

            foreach ($rule_array as $rule) {
                if ($rule === 'required' && empty($value)) {
                    $this->errors[$field] = ucfirst($field) . " is required.";
                } elseif ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field] = "Invalid email format.";
                } elseif (strpos($rule, 'min:') === 0) {
                    $min = substr($rule, 4);
                    if (strlen($value) < $min) {
                        $this->errors[$field] = ucfirst($field) . " must be at least $min characters.";
                    }
                }
            }
        }
        return empty($this->errors);
    }

    public function getErrors() {
        return $this->errors;
    }
}
?>
