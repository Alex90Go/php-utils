<?php
/**
 * String helpers.
 */
class Strings {
    public static function slug($s) {
        $s = strtolower(trim($s));
        $s = preg_replace('/[^a-z0-9]+/', '-', $s);
        return trim($s, '-');
    }

    public static function excerpt($s, $len = 160) {
        $s = trim(strip_tags($s));
        if (mb_strlen($s) <= $len) return $s;
        return mb_substr($s, 0, $len) . '…';
    }

    public static function truncate($s, $len) {
        return mb_substr($s, 0, $len);
    }

    public static function titleCase($s) {
        return ucwords(strtolower($s));
    }
}
