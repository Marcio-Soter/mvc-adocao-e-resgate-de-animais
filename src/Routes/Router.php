<?php

namespace Marcio\Src\Routes;

class Router {

    private static $routes = [];

    public static function get($uri, $controller, $method){
        self::$routes['GET'][$uri] = [$controller, $method];
    }

    public static function post($uri, $controller, $method){
        self::$routes['POST'][$uri] = [$controller, $method];
    }

    public static function run(){

        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // ajustar base do projeto
         // $uri = str_replace('/marcio.sistem/MVC-teste-com-banco/public', '', $uri);
        if($uri != '/'){
            $uri = rtrim($uri,'/');
        }
        if(empty($uri)){
            $uri = '/';
        }

        if(isset(self::$routes[$requestMethod][$uri])){

            [$controller, $method] = self::$routes[$requestMethod][$uri];

            $controllerInstance = new $controller();

            $controllerInstance->$method();

        } else {
            echo "Rota não encontrada!";
        }

    }
}
