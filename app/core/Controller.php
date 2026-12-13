<?php
namespace Core;

/**
 * Base Controller Class
 * All controllers extend this class
 */
class Controller
{
    /**
     * Load a view
     */
    protected function view($view, $data = [])
    {
        extract($data);
        $viewFile = APP_PATH . '/views/' . $view . '.php';
        
        if (!file_exists($viewFile)) {
            die("View not found: $view");
        }

        require_once $viewFile;
    }

    /**
     * Load a view with layout
     */
    protected function render($view, $data = [], $layout = 'layout')
    {
        $data['csrfToken'] = $this->csrfToken();
        extract($data);
        
        // Start output buffering
        ob_start();
        
        // Load the view
        $viewFile = APP_PATH . '/views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View not found: $view");
        }
        
        // Get view content
        $content = ob_get_clean();
        
        // Load layout
        $layoutFile = APP_PATH . '/views/layouts/' . $layout . '.php';
        if (file_exists($layoutFile)) {
            require_once $layoutFile;
        } else {
            echo $content;
        }
    }

    /**
     * Return JSON response
     */
    protected function json($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Redirect to URL
     */
    protected function redirect($url)
    {
        header('Location: ' . BASE_URL . $url);
        exit;
    }

    /**
     * Check if user is authenticated
     */
    protected function isAuthenticated()
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Require authentication
     */
    protected function requireAuth()
    {
        if (!$this->isAuthenticated()) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            $this->redirect('/auth/login');
        }
    }

    /**
     * Get current user
     */
    protected function getUser()
    {
        if ($this->isAuthenticated()) {
            return $_SESSION['user'];
        }
        return null;
    }

    /**
     * Get a session-bound token for state-changing forms.
     */
    protected function csrfToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

}
