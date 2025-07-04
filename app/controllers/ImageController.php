<?php

namespace app\controllers;

use app\core\View;

class ImageController
{
    protected $view;
    public function __construct()
    {
        $this->view = new View();
    }
    public function test()
    {
        $this->view->render('index_testN', [
            'title' => 'TestPage',
        ]);
    }
}