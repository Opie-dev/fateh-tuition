<?php

/**
 * Base Controller Class
 * Common functionality for all controllers
 */

abstract class Controller
{
    protected array $data = [];

    /**
     * Render a view with data
     */
    protected function view(string $view, array $data = []): void
    {
        // Merge controller data with view-specific data
        $data = array_merge($this->data, $data);

        // Extract data to variables
        extract($data);

        // Build view path
        $viewPath = __DIR__ . '/../views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewPath)) {
            die("View not found: {$view}");
        }

        // Start output buffering
        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        echo $content;
    }

    /**
     * Render view with layout
     */
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        // Merge controller data with view-specific data
        $data = array_merge($this->data, $data);

        // Extract data to variables
        extract($data);

        // Build view path
        $viewPath = __DIR__ . '/../views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewPath)) {
            die("View not found: {$view}");
        }

        // Capture view content
        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        // Load layout with content
        $layoutPath = __DIR__ . '/../views/layouts/' . $layout . '.php';

        if (file_exists($layoutPath)) {
            require $layoutPath;
        } else {
            echo $content;
        }
    }

    /**
     * Redirect to URL
     */
    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    /**
     * Redirect back with message
     */
    protected function back(string $message = '', string $type = 'info'): void
    {
        if ($message) {
            $this->flash($message, $type);
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? APP_URL;
        $this->redirect($referer);
    }

    /**
     * Set flash message
     */
    protected function flash(string $message, string $type = 'info'): void
    {
        $_SESSION['flash'] = [
            'message' => $message,
            'type' => $type
        ];
    }

    /**
     * Return JSON response
     */
    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Return success JSON response
     */
    protected function success(string $message, array $data = []): void
    {
        $this->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    /**
     * Return error JSON response
     */
    protected function error(string $message, int $statusCode = 400): void
    {
        $this->json([
            'success' => false,
            'message' => $message
        ], $statusCode);
    }

    /**
     * Validate request data
     */
    protected function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $ruleString) {
            $fieldRules = explode('|', $ruleString);
            $value = $data[$field] ?? null;

            foreach ($fieldRules as $rule) {
                $params = [];

                if (strpos($rule, ':') !== false) {
                    [$rule, $paramString] = explode(':', $rule, 2);
                    $params = explode(',', $paramString);
                }

                $error = $this->validateRule($field, $value, $rule, $params, $data);

                if ($error) {
                    $errors[$field] = $error;
                    break; // Stop at first error for this field
                }
            }
        }

        return $errors;
    }

    /**
     * Apply single validation rule
     */
    private function validateRule(string $field, $value, string $rule, array $params, array $data): ?string
    {
        $fieldName = ucfirst(str_replace('_', ' ', $field));

        switch ($rule) {
            case 'required':
                if (empty($value) && $value !== '0') {
                    return "{$fieldName} is required.";
                }
                break;

            case 'email':
                if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    return "{$fieldName} must be a valid email address.";
                }
                break;

            case 'min':
                if ($value && strlen($value) < (int)$params[0]) {
                    return "{$fieldName} must be at least {$params[0]} characters.";
                }
                break;

            case 'max':
                if ($value && strlen($value) > (int)$params[0]) {
                    return "{$fieldName} must not exceed {$params[0]} characters.";
                }
                break;

            case 'numeric':
                if ($value && !is_numeric($value)) {
                    return "{$fieldName} must be a number.";
                }
                break;

            case 'confirmed':
                $confirmField = $field . '_confirmation';
                if ($value !== ($data[$confirmField] ?? null)) {
                    return "{$fieldName} confirmation does not match.";
                }
                break;

            case 'unique':
                // Format: unique:table,column
                if ($value) {
                    $table = $params[0];
                    $column = $params[1] ?? $field;
                    $exceptId = $params[2] ?? null;

                    $sql = "SELECT COUNT(*) FROM {$table} WHERE {$column} = ?";
                    $sqlParams = [$value];

                    if ($exceptId) {
                        $sql .= " AND id != ?";
                        $sqlParams[] = $exceptId;
                    }

                    require_once __DIR__ . '/Database.php';
                    if (Database::fetchColumn($sql, $sqlParams) > 0) {
                        return "{$fieldName} is already taken.";
                    }
                }
                break;

            case 'in':
                if ($value && !in_array($value, $params)) {
                    return "{$fieldName} must be one of: " . implode(', ', $params) . ".";
                }
                break;

            case 'date':
                if ($value && !strtotime($value)) {
                    return "{$fieldName} must be a valid date.";
                }
                break;
        }

        return null;
    }

    /**
     * Get POST data safely
     */
    protected function input(string $key, $default = null)
    {
        return $_POST[$key] ?? $default;
    }

    /**
     * Get GET data safely
     */
    protected function query(string $key, $default = null)
    {
        return $_GET[$key] ?? $default;
    }

    /**
     * Check if request is POST
     */
    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Check if request is AJAX
     */
    protected function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Verify CSRF token
     */
    protected function verifyCsrf(): bool
    {
        $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }

    /**
     * Abort with error
     */
    protected function abort(int $code, string $message = ''): void
    {
        http_response_code($code);

        $messages = [
            403 => 'Forbidden',
            404 => 'Not Found',
            500 => 'Internal Server Error'
        ];

        $message = $message ?: ($messages[$code] ?? 'Error');

        $this->view('errors/' . $code, [
            'message' => $message,
            'code' => $code
        ]);
        exit;
    }
}
