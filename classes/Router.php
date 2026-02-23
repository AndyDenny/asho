<?php

namespace classes;

class Router
{
    private static string $sClassName = 'Main';

    public static function prepareQuery(): void
    {
        $s_query = rtrim($_SERVER['QUERY_STRING'], '/');
        $ar_query = explode('/', $s_query);
        if (isset($ar_query[0]) && strlen($ar_query[0]) > 0)
            self::$sClassName = $ar_query[0];
        if (count($ar_query) > 1) {
            $s_last_index = $ar_query[count($ar_query)-1];
            $ar_get_params = explode('&', $s_last_index);
        }
        self::getController();
    }

    private static function getController(): void
    {
        $class_name = self::$sClassName;
        $controller = "{$class_name}Controller";
        echo $controller;
//        class_exists();
//        method_exists();
    }

}