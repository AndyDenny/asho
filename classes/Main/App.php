<?php
namespace classes\Main;

use classes\Router;


class App{
    public function __construct() {
       Router::prepareQuery();
       echo "-==App start==-<br>";
    }
}

