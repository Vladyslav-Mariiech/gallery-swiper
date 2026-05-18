<?php

//include_once '..' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'config.php';

spl_autoload_register(function ($class){
    $file = '../' . str_replace('\\' , '/', $class) . '.php';
    if (file_exists($file)){
        include_once  $file;
        return true;
    }
    return false;
});

new app\core\Route();