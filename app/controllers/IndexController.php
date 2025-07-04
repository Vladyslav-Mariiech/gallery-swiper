<?php


namespace app\controllers;

use app\core\View;

class IndexController
{
    protected $view;

    public function __construct()
    {
        $this->view = new View();
    }

    public function index(): void
    {
        $this->view->render('index_index', [
            'title' => 'Home',
        ]);
    }
    public function test()
    {
        $this->view->render('index_testN', [
            'title' => 'TestPage',
        ]);
    }
}