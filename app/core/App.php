<?php
declare(strict_types=1);

namespace AppCore;

class App
{
    protected string $controllerName = 'HomeController';
    protected Controller $controller;
    protected string $method = 'index';
    protected array $params = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        if (isset($url[0])) {
            $controllerName = ucfirst($url[0]) . 'Controller';
            $controllerFile = BASE_PATH . '/app/controllers/' . $controllerName . '.php';
            if (file_exists($controllerFile)) {
                $this->controllerName = $controllerName;
                unset($url[0]);
            }
        }

        require_once BASE_PATH . '/app/controllers/' . $this->controllerName . '.php';
        $class = '\\AppControllers\\' . $this->controllerName;
        $this->controller = new $class();

        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseUrl(): array
    {
        if (isset($_GET['url'])) {
            $clean = rtrim($_GET['url'], '/');
            $clean = filter_var($clean, FILTER_SANITIZE_URL);
            return explode('/', $clean);
        }
        return [];
    }
}


