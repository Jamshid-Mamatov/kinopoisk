<?php

namespace App;

class App
{

    public function run()
    {
        echo "Hello World";
        //dd(APP_PATH);
        $routes = require_once APP_PATH . '/../config/routes.php';

        $uri=$_SERVER['REQUEST_URI'];
        $routes[$uri]();
    }

}