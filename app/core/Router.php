<?php
namespace Core;

/**
 * Router Class
 * Handles URL routing and dispatching
 */
class Router
{
    private $routes = [];
    private $params = [];

    /**
     * Add a GET route
     */
    public function get($route, $handler)
    {
        $this->addRoute('GET', $route, $handler);
    }

    /**
     * Add a POST route
     */
    public function post($route, $handler)
    {
        $this->addRoute('POST', $route, $handler);
    }

    /**
     * Add a route
     */
    private function addRoute($method, $route, $handler)
    {
        // Convert route pattern to regex
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $route);
        $pattern = '#^' . $pattern . '$#';

        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler,
            'route' => $route
        ];
    }

    /**
     * Dispatch the request
     */
    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $this->getUri();

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['pattern'], $uri, $matches)) {
                if ($method === 'POST' && !$this->hasValidCsrfToken()) {
                    $this->rejectInvalidCsrfToken();
                }

                // Extract parameters
                $this->params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                // Parse handler
                list($controller, $action) = explode('@', $route['handler']);

                // Add Controllers namespace if not already present
                if (strpos($controller, 'Controllers\\') !== 0) {
                    $controller = 'Controllers\\' . $controller;
                }

                // Instantiate controller and call action
                $this->callAction($controller, $action);
                return;
            }
        }

        // No route found - 404
        $this->notFound();
    }

    private function hasValidCsrfToken()
    {
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        $submittedToken = $_POST['csrf_token'] ?? '';

        return \is_string($sessionToken) &&
            \is_string($submittedToken) &&
            $sessionToken !== '' &&
            hash_equals($sessionToken, $submittedToken);
    }

    private function rejectInvalidCsrfToken()
    {
        http_response_code(403);

        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        if ($isAjax || strpos($accept, 'application/json') !== false) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Your session token expired. Refresh the page and try again.'
            ]);
            exit;
        }

        header('Content-Type: text/html; charset=UTF-8');
        echo '<!doctype html><html lang="en"><meta charset="utf-8"><title>Request expired</title>'
            . '<body style="font-family:system-ui,sans-serif;max-width:36rem;margin:4rem auto;padding:0 1rem;">'
            . '<h1>Request expired</h1>'
            . '<p>Your form session expired or was invalid. Go back, refresh the page, and try again.</p>'
            . '<p><a href="' . htmlspecialchars(BASE_URL . '/', ENT_QUOTES, 'UTF-8') . '">Return to the store</a></p>'
            . '</body></html>';
        exit;
    }

    /**
     * Call controller action
     */
    private function callAction($controller, $action)
    {
        // Don't manually check file - let autoloader handle it
        // Just try to instantiate the class

        if (!class_exists($controller)) {
            die("Controller not found: $controller");
        }

        $controllerInstance = new $controller();

        if (!method_exists($controllerInstance, $action)) {
            die("Method $action not found in controller $controller");
        }

        call_user_func_array([$controllerInstance, $action], $this->params);
    }

    /**
     * Get URI
     */

    private function getUri()
    {
        $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
        $basePath = parse_url(BASE_URL, PHP_URL_PATH) ?: '';
        $basePath = rtrim($basePath, '/');

        if (
            $basePath !== '' &&
            ($requestPath === $basePath || strpos($requestPath, $basePath . '/') === 0)
        ) {
            $requestPath = substr($requestPath, strlen($basePath));
        }

        return '/' . trim($requestPath, '/');
    }

    /**
     * 404 Not Found
     */
    private function notFound()
    {
        http_response_code(404);
        require_once APP_PATH . '/views/errors/404.php';
        exit;
    }
}
