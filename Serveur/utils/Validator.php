<?php

class Validator {
    public static function require(array $data, array $fields): void {
        foreach ($fields as $field) {
            if (empty($data[$field]) && !is_numeric($data[$field])) {
                throw new \InvalidArgumentException();
            }
        }
    }


    public static function emailFormat(string $email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException();
        }
    }
}
