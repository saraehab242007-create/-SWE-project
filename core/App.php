<?php

class App
{
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct()
    {
        $url = $this->parseUrl();
        $controllersPath = dirname(__DIR__) . '/app/controllers/';

        // /admin-instructor -> AdminInstructorController
        if (isset($url[0]) && $url[0] !== '') {
            $controllerName = str_replace(' ', '', ucwords(str_replace('-', ' ', $url[0]))) . 'Controller';

            if (file_exists($controllersPath . $controllerName . '.php')) {
                $this->controller = $controllerName;
                unset($url[0]);
            } else {
                http_response_code(404);
                exit('404 - Page not found');
            }
        }

        require_once $controllersPath . $this->controller . '.php';

        $this->controller = new $this->controller;

        // /signup/store -> store()
        if (isset($url[1]) && is_callable([$this->controller, $url[1]])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        $this->params = $url ? array_values($url) : [];

        call_user_func_array(
            [$this->controller, $this->method],
            $this->params
        );
    }

    private function parseUrl(): array
    {
        if (isset($_GET['url'])) {
            return explode(
                '/',
                filter_var(
                    rtrim($_GET['url'], '/'),
                    FILTER_SANITIZE_URL
                )
            );
        }

        return [];
    }
}