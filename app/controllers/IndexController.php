<?php

namespace app\controllers;

use app\core\Response;

class IndexController
{
    public function index()
    {
        Response::view();
    }
}