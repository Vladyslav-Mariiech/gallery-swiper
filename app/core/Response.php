<?php

namespace app\core;

class Response
{
    static public function status(int $status)
    {
        http_response_code($status);
    }
    static public function view()
    {
        include_once '..' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'templates' . DIRECTORY_SEPARATOR . 'default.php';
    }
}