<?php

use Illuminate\Support\Str;

if (!function_exists('auth')) {
    function auth()
    {
        return app('auth');
    }
}

if (!function_exists('view')) {
    function view($view, $data = [])
    {
        return app('view')->make($view, $data);
    }
}

if (!function_exists('route')) {
    function route($name, $parameters = [])
    {
        return app('url')->route($name, $parameters);
    }
}

if (!function_exists('session')) {
    function session($key = null, $default = null)
    {
        if (is_null($key)) {
            return app('session');
        }
        return app('session')->get($key, $default);
    }
}

if (!function_exists('redirect')) {
    function redirect($to = null)
    {
        $redirect = app('redirect');
        if (is_null($to)) {
            return $redirect;
        }
        return $redirect->to($to);
    }
}

if (!function_exists('Str')) {
    \Illuminate\Support\Facades\Blade::stringable();
}
