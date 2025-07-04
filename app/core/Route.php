<?php

namespace app\core;

use app\exceptions\HttpNotFoundException;

class Route
{

    public function __construct()
    {
        try {
            $this->init();
        } catch (HttpNotFoundException $e) {
            $this->notFound();
        }
    }

    protected function init()
    {
        $uri = $_SERVER['REQUEST_URI'];
        $uriComponents = explode('/', $uri);
        array_shift($uriComponents);
        $controllerName = 'index';
        $action = 'index';
        if (!empty($uriComponents[0])){
            $controllerName = strtolower($uriComponents[0]);
        }
        if (!empty($uriComponents[1])){
            $action = strtolower($uriComponents[1]);
        }
        $controllerClass = 'app' . DIRECTORY_SEPARATOR . 'controllers' . DIRECTORY_SEPARATOR . ucfirst($controllerName) . 'Controller';
        if (!class_exists($controllerClass)){
            throw new HttpNotFoundException();
        }
        $controller = new $controllerClass;
        if (!method_exists($controller, $action)){
            throw new HttpNotFoundException();
        }
        $controller->$action();
    }

    protected function NotFound()
    {
        Response::status(404);
        exit();
    }
}