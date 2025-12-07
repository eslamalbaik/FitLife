<?php

namespace Core;
use Core\Config;

class Router
{
    protected $routes = [];
    protected $routable_links = [];

    private function routable($route, string|null $routable): void
    {
        if ($routable) {
            if (!$route["name"])
                dd("Route name is required for routable routes");
            $this->routable_links[$route["uri"]] = $route["name"];
        }
    }
    private function add($method, $uri, $controller, ?string $name = null): array
    {
        // Check if controller uses ClassName@method syntax
        if (strpos($controller, '@') !== false) {
            list($className, $methodName) = explode('@', $controller);
            $route = [
                "method" => $method,
                "uri" => Config::get("app")["root"] . $uri,
                "controller" => "Http\\Controllers\\$className",
                "action" => $methodName,
                "name" => $name,
            ];
        } else {
            // Legacy file path support
            $route = [
                "method" => $method,
                "uri" => Config::get("app")["root"] . $uri,
                "controller" => "Http/Controllers/$controller",
                "name" => $name,
            ];
        }

        $this->routes[] = $route;

        return $route;
    }
    public function name(&$route, $name): void
    {
        $route["name"] = $name;
    }
    public function get($uri, $controller, ?string $name = null, ?bool $routable = null)
    {
        $route = $this->add("GET", $uri, $controller, $name);
        $this->routable($route, $routable);
        return $this;
    }
    public function post($uri, $controller, ?string $name = null, ?bool $routable = null)
    {
        $this->add("POST", $uri, $controller, $name);
        return $this;
    }
    public function delete($uri, $controller, ?string $name = null, ?bool $routable = null)
    {
        $this->add("DELETE", $uri, $controller, $name);
        return $this;
    }
    public function put($uri, $controller, ?string $name = null, ?bool $routable = null)
    {
        $this->add("PUT", $uri, $controller, $name);
        return $this;
    }
    public function patch($uri, $controller, ?string $name = null, ?bool $routable = null)
    {
        $this->add("PATCH", $uri, $controller, $name);
        return $this;
    }

    /** Add role to the route, to be authorized
     * @param $role
     * @return void
     */
    public function only($role) {
        $this->routes[array_key_last($this->routes)]["role"] = $role;
    }

    public function getRoutes(): array
    {
        return $this->routes;
    }

    public function getRouteUrl(string $name): string {
        $routeIndex = array_search($name, array_column($this->routes, "name"));
        
        if ($routeIndex === false) {
            throw new \Exception("Route '{$name}' not found");
        }
        
        $route = $this->routes[$routeIndex];
        return $route["uri"];
    }

    public function getRoutableLinks(): array
    {
        return $this->routable_links;
    }

    private function findRoute(string $path, string $method): array
    {
        foreach ($this->routes as $route) {
            if ($route["uri"] === $path && $route["method"] === $method) {
                \Http\Middlewares\Authorization::handle($route["role"] ?? null);
                return $route;
            }
        }
        return [];
    }
    public function route(string $path, string $method): void
    {
        $route = $this->findRoute($path, $method);

        // dd($path, $method, $route);

        if (!$route)
            Response::abort(Response::NOT_FOUND);

        // Check if route has an action (ClassName@method syntax)
        if (isset($route["action"])) {
            // Instantiate controller and call method
            $controllerClass = $route["controller"];
            $action = $route["action"];
            
            // Include the controller file
            $controllerFile = str_replace('\\', '/', $controllerClass) . '.php';
            require_once base_path($controllerFile);
            
            // Instantiate controller and call method
            $controller = new $controllerClass();
            
            // Pass appropriate data based on HTTP method
            if ($method === 'POST') {
                $result = $controller->$action($_POST);
            } elseif ($method === 'GET') {
                $result = $controller->$action($_GET);
            } else {
                // For PUT, PATCH, DELETE, etc., use $_POST or $_REQUEST
                $result = $controller->$action($_POST);
            }
            
            // Handle the result if needed
            if ($result !== null) {
                // Handle controller response
                if ($result === true) {
                    // Success - redirect or continue
                    // You can add success handling logic here
                } else {
                    // Error - set session error and redirect back
                    if (session_status() === PHP_SESSION_NONE) {
                        session_start();
                    }

                    $_SESSION['error'] = $result;
                    header("Location: " . $this->previousUrl());
                }
            }
        } else {
            // Legacy file path support
            $Method = $method;
            require_once base_path($route["controller"]);    
        }
    }

    public function previousUrl(): string {
        $referer = $_SERVER["HTTP_REFERER"] ?? "/";
        // dd ($referer);
        
        // If referer is a full URL, extract just the path
        if (strpos($referer, 'http://') === 0 || strpos($referer, 'https://') === 0) {
            $parsed = parse_url($referer);
            return $parsed['path'] ?? "/";
        }
        
        return $referer;
    }
}