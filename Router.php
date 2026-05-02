<?php

class Router {
    private $routes = [];

    public function add(string $route, array|callable $handler): void {
        $this->routes[$route] = $handler;
    }

    public function dispatch(string $defaultRoute): void {
        $requestRoute = $_GET['action'] ?? $defaultRoute;

        if (!isset($this->routes[$requestRoute])) {
            http_response_code(404);
            echo "Ruta no encontrada";
            return;
        }

        $handler = $this->routes[$requestRoute];

        // Si es callable directo
        if (is_callable($handler)) {
            call_user_func($handler);
            return;
        }

        // 🔥 AQUÍ está la clave MVC
        if (is_array($handler)) {
            $controllerName = $handler[0];
            $method         = $handler[1];

            require_once __DIR__ . "/controllers/$controllerName.php";

            $controller = new $controllerName();

            if (!method_exists($controller, $method)) {
                die("Método $method no existe en $controllerName");
            }

            call_user_func([$controller, $method]);
            return;
        }

        http_response_code(500);
        echo "Error en router";
    }
}