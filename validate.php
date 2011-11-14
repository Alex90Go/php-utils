<?php
/**
 * Tiny validators.
 */
class Validate {
    public static function email($v) {
        return filter_var($v, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function required($v) {
        return $v !== null && $v !== '' && $v !== array();
    }

    public static function in($v, array $allowed) {
        return in_array($v, $allowed, true);
    }

    public static function between($v, $lo, $hi) {
        return is_numeric($v) && $v >= $lo && $v <= $hi;
    }

    public static function all(array $data, array $rules) {
        $errors = array();
        foreach ($rules as $field => $checks) {
            $val = isset($data[$field]) ? $data[$field] : null;
            foreach ($checks as $c) {
                if ($c === 'required' && !self::required($val))
                    $errors[] = "$field is required";
                if ($c === 'email' && !self::email((string)$val))
                    $errors[] = "$field is not an email";
            }
        }
        return $errors;
    }
}
