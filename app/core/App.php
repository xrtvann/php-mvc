<?php

class App
{

    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {
        $url = $this->parseURL();

        // Parse URL to get fileName Controller
        $fileController = $this->controller;
        if (isset($url[0])) {
            $fileController = ucwords($url[0]) . 'Controller';
        }

        // Check file Conctroller
        if (file_exists('../app/controllers/' . $fileController . '.php')) {
            $this->controller = $fileController;
            unset($url[0]);
        }

        require_once '../app/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // Check Method on Class
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // Get Parameters if exist
        if (!empty($url)) {
            $this->params = array_values($url);
        }
        // Run Controller, Method, and Parameters if exist
        call_user_func_array([$this->controller, $this->method], $this->params);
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