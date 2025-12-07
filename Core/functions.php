<?php

declare(strict_types=1);

/**
 * Dump and Die
 */
function dd($value)
{
    echo "<pre>";
    print_r($value);
    echo "</pre>";

    die();
}

/**
 * Purify the input
 */
function purify($input)
{
    return htmlentities(trim($input), ENT_QUOTES, "UTF-8");
}

function authorize(bool $condition): bool
{
    if ($condition === false)
        Core\Response::abort(\Core\Response::UNAUTHORIZED);
    return true;
}

function abort($code)
{
    return view("errors/error_view.php", ["code" => $code]);
}

function base_path($path)
{
    return __DIR__ . "/../" . $path;
}

function public_path($path, $version = null)
{
    $baseUrl = \Core\Config::get('app')['base_url'] . "/public/" . $path;
    
    // Add version parameter to prevent caching (for CSS/JS files)
    if ($version === null && (strpos($path, '.css') !== false || strpos($path, '.js') !== false)) {
        $version = time(); // Use timestamp for development
    }
    
    if ($version !== null) {
        $separator = strpos($baseUrl, '?') !== false ? '&' : '?';
        $baseUrl .= $separator . 'v=' . $version;
    }
    
    return $baseUrl;
}

function redirect($path)
{
    // If path is already a full URL, use it as is
    if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
        header("Location: " . $path);
    } else {
        // Otherwise, start from base /native/
        header("Location: /native" . $path);
    }
    exit();
}

function login($user)
{
    $_SESSION["user"] = $user;
}

/** remove all cookies, sessions
 * @return void
 */
function view(string $path, ?array $data = []): void
{
    // Make router globally available in views
    global $router;
    
    // Merge router with provided data
    $viewData = array_merge(['router' => $router], $data);
    
    extract($viewData);
    require_once base_path("views/$path");
    return;
}

function logError($msg) {
    $logFile = __DIR__ . "/../../db_errors.log";
    error_log("[" . date("Y-m-d H:i:s") . "] ".$msg, 3, $logFile);
}

/**
 * Generate URL for a named route
 * @param string $name Route name
 * @return string
 */
function route(string $name): string {
    global $router;
    return $router->getRouteUrl($name);
}

/**
 * Generate URL for a route with parameters
 * @param string $name Route name
 * @param array $params Parameters to replace in URL
 * @return string
 */
function route_with_params(string $name, array $params = []): string {
    global $router;
    $url = $router->getRouteUrl($name);
    
    foreach ($params as $key => $value) {
        $url = str_replace("{{$key}}", $value, $url);
    }
    
    return $url;
}

/**
 * Check if current route matches the given name
 * @param string $name Route name
 * @return bool
 */
function is_route(string $name): bool {
    global $router;
    $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $routeUrl = $router->getRouteUrl($name);
    $routePath = parse_url($routeUrl, PHP_URL_PATH);
    
    return $currentPath === $routePath;
}