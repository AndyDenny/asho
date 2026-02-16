<?php

namespace classes;

class Router
{
    public static $s_class_name = 'Main';

    public static function prepareQuery()
    {
        $s_query = rtrim($_SERVER['QUERY_STRING'], '/');
        $ar_query = explode('/', $s_query);
        if ( isset($ar_query[0]) && strlen($ar_query[0]) > 0)
            self::$s_class_name = $ar_query[0];
        if (count($ar_query) > 1) {
            $s_last_index = $ar_query[count($ar_query)-1];
            $ar_get_params = explode('&', $s_last_index);
        }
        self::getController();
    }

    public static function getController()
    {
        $class_name = self::$s_class_name;
        $controller = "{$class_name}Controller";
        echo $controller;
//        class_exists();
//        method_exists();
    }

}