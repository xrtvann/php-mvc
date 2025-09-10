<?php

class App
{

    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {
        $url = $this->parseURL();
        $fileController = $this->controller;
        if (isset($url[0])) {
            $fileController = ucwords($url[0]) . 'Controller';
        }

        if (file_exists('../app/controllers/' . $fileController . '.php')) {

            var_dump($fileController);
        }
    }

    public function parseURL()
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
    }
}