<?php
class Router {
    public function handleRequest() {
        $url = $_GET['url'] ?? 'auth/login';
        $url = trim($url, '/');
        $segments = explode('/', $url);

        $controllerName = ucfirst($segments[0]) . 'Controller';
        $method = $segments[1] ?? 'index';
        $params = array_slice($segments, 2);

        $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            die('Không tìm thấy controller.');
        }
        require_once $controllerFile;
        $controller = new $controllerName();

        if (!method_exists($controller, $method)) {
            die('Không tìm thấy method.');
        }

        call_user_func_array([$controller, $method], $params);
    }
}