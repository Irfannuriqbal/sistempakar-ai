<?php

namespace App\Services;

class Str
{
    public static function limit($string, $limit = 100, $end = '...')
    {
        if (mb_strlen($string) <= $limit) {
            return $string;
        }
        return mb_substr($string, 0, $limit) . $end;
    }
}

// Register blade helper
if (!function_exists('route')) {
    function route($name, $params = [])
    {
        return '';
    }
}
