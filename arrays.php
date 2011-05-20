<?php
/**
 * Array helpers. PHP 5.2+, no namespaces.
 */
class Arrays {
    public static function pluck($rows, $key) {
        $out = array();
        foreach ($rows as $r) {
            if (isset($r[$key])) $out[] = $r[$key];
        }
        return $out;
    }

    public static function groupBy($rows, $key) {
        $out = array();
        foreach ($rows as $r) {
            $k = isset($r[$key]) ? $r[$key] : '__none__';
            $out[$k][] = $r;
        }
        return $out;
    }

    public static function flatten($rows) {
        $out = array();
        array_walk_recursive($rows, function ($v) use (&$out) {
            $out[] = $v;
        });
        return $out;
    }

    public static function uniqueBy($rows, $key) {
        $seen = array(); $out = array();
        foreach ($rows as $r) {
            $k = isset($r[$key]) ? $r[$key] : spl_object_hash($r);
            if (!isset($seen[$k])) { $seen[$k] = 1; $out[] = $r; }
        }
        return $out;
    }
}
