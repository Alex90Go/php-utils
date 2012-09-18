<?php
/**
 * JSON read/write with sane defaults.
 */
class JsonIO {
    public static function encode($data, $pretty = false) {
        $flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
        if ($pretty) $flags |= JSON_PRETTY_PRINT;
        return json_encode($data, $flags);
    }

    public static function decode($str, $assoc = true) {
        return json_decode($str, $assoc);
    }

    public static function write($path, $data) {
        return file_put_contents(
            $path, self::encode($data, true)) !== false;
    }

    public static function read($path) {
        return self::decode((string)file_get_contents($path));
    }
}
