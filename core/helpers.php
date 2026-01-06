<?php

/**
 * Helper Functions
 * Utility functions used throughout the application
 */

/**
 * Redirect to a URL
 */
function redirect(string $url): void
{
    header("Location: {$url}");
    exit;
}

/**
 * Get base URL
 */
function baseUrl(string $path = ''): string
{
    return APP_URL . ($path ? '/' . ltrim($path, '/') : '');
}

/**
 * Generate URL for a page
 */
function url(string $page, array $params = []): string
{
    $url = APP_URL . '/index.php?page=' . $page;

    if (!empty($params)) {
        $url .= '&' . http_build_query($params);
    }

    return $url;
}

/**
 * Get asset URL
 */
function asset(string $path): string
{
    return APP_URL . '/public/' . ltrim($path, '/');
}

/**
 * Sanitize output for HTML
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize input data
 */
function sanitize($data)
{
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }

    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Get old input value (for form repopulation)
 */
function old(string $key, string $default = ''): string
{
    return $_SESSION['old_input'][$key] ?? $default;
}

/**
 * Store old input in session
 */
function flashOldInput(array $data): void
{
    $_SESSION['old_input'] = $data;
}

/**
 * Clear old input from session
 */
function clearOldInput(): void
{
    unset($_SESSION['old_input']);
}

/**
 * Set flash message
 */
function flash(string $message, string $type = 'info'): void
{
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Get and clear flash message
 */
function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Check if there's a flash message
 */
function hasFlash(): bool
{
    return isset($_SESSION['flash']);
}

/**
 * Format date for display
 */
function formatDate(?string $date, string $format = 'd M Y'): string
{
    if (!$date) return '-';
    return date($format, strtotime($date));
}

/**
 * Format datetime for display
 */
function formatDateTime(?string $datetime, string $format = 'd M Y, h:i A'): string
{
    if (!$datetime) return '-';
    return date($format, strtotime($datetime));
}

/**
 * Format money
 */
function formatMoney(float $amount, string $currency = 'RM'): string
{
    return $currency . ' ' . number_format($amount, 2);
}

/**
 * Generate receipt number
 */
function generateReceiptNo(): string
{
    $prefix = 'RCP';
    $date = date('Ym');

    // Get last receipt number for this month
    require_once __DIR__ . '/Database.php';
    $sql = "SELECT receipt_no FROM payments WHERE receipt_no LIKE ? ORDER BY id DESC LIMIT 1";
    $lastReceipt = Database::fetchColumn($sql, [$prefix . '-' . $date . '-%']);

    if ($lastReceipt) {
        $lastNumber = (int) substr($lastReceipt, -4);
        $newNumber = $lastNumber + 1;
    } else {
        $newNumber = 1;
    }

    return sprintf('%s-%s-%04d', $prefix, $date, $newNumber);
}

/**
 * Get current page from URL
 */
function currentPage(): string
{
    return $_GET['page'] ?? 'home';
}

/**
 * Get current action from URL
 */
function currentAction(): string
{
    return $_GET['action'] ?? 'index';
}

/**
 * Check if current page matches
 */
function isPage(string $page): bool
{
    return currentPage() === $page;
}

/**
 * Check if current action matches
 */
function isAction(string $action): bool
{
    return currentAction() === $action;
}

/**
 * Get active class for navigation
 */
function activeClass(string $page, string $action = ''): string
{
    if (currentPage() === $page) {
        if ($action === '' || currentAction() === $action) {
            return 'active';
        }
    }
    return '';
}

/**
 * Generate pagination HTML
 */
function pagination(array $data, string $baseUrl): string
{
    if ($data['last_page'] <= 1) {
        return '';
    }

    $html = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center">';

    // Previous button
    $prevDisabled = $data['current_page'] <= 1 ? 'disabled' : '';
    $prevUrl = $data['current_page'] > 1 ? $baseUrl . '&p=' . ($data['current_page'] - 1) : '#';
    $html .= "<li class='page-item {$prevDisabled}'><a class='page-link' href='{$prevUrl}'>&laquo;</a></li>";

    // Page numbers
    $start = max(1, $data['current_page'] - 2);
    $end = min($data['last_page'], $data['current_page'] + 2);

    if ($start > 1) {
        $html .= "<li class='page-item'><a class='page-link' href='{$baseUrl}&p=1'>1</a></li>";
        if ($start > 2) {
            $html .= "<li class='page-item disabled'><span class='page-link'>...</span></li>";
        }
    }

    for ($i = $start; $i <= $end; $i++) {
        $active = $i === $data['current_page'] ? 'active' : '';
        $html .= "<li class='page-item {$active}'><a class='page-link' href='{$baseUrl}&p={$i}'>{$i}</a></li>";
    }

    if ($end < $data['last_page']) {
        if ($end < $data['last_page'] - 1) {
            $html .= "<li class='page-item disabled'><span class='page-link'>...</span></li>";
        }
        $html .= "<li class='page-item'><a class='page-link' href='{$baseUrl}&p={$data['last_page']}'>{$data['last_page']}</a></li>";
    }

    // Next button
    $nextDisabled = $data['current_page'] >= $data['last_page'] ? 'disabled' : '';
    $nextUrl = $data['current_page'] < $data['last_page'] ? $baseUrl . '&p=' . ($data['current_page'] + 1) : '#';
    $html .= "<li class='page-item {$nextDisabled}'><a class='page-link' href='{$nextUrl}'>&raquo;</a></li>";

    $html .= '</ul></nav>';

    return $html;
}

/**
 * Get status badge HTML
 */
function statusBadge(string $status): string
{
    $badges = [
        'active' => '<span class="badge bg-success">Active</span>',
        'inactive' => '<span class="badge bg-secondary">Inactive</span>',
        'present' => '<span class="badge bg-success">Present</span>',
        'absent' => '<span class="badge bg-danger">Absent</span>',
        'late' => '<span class="badge bg-warning text-dark">Late</span>',
        'paid' => '<span class="badge bg-success">Paid</span>',
        'unpaid' => '<span class="badge bg-danger">Unpaid</span>',
        'partial' => '<span class="badge bg-warning text-dark">Partial</span>',
        'dropped' => '<span class="badge bg-secondary">Dropped</span>',
    ];

    return $badges[$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
}

/**
 * Get role badge HTML
 */
function roleBadge(string $role): string
{
    $badges = [
        'admin' => '<span class="badge bg-danger">Admin</span>',
        'tutor' => '<span class="badge bg-primary">Tutor</span>',
        'student' => '<span class="badge bg-info">Student</span>',
    ];

    return $badges[$role] ?? '<span class="badge bg-secondary">' . ucfirst($role) . '</span>';
}

/**
 * Handle file upload
 */
function uploadFile(array $file, string $directory, array $allowedTypes = []): array
{
    $result = [
        'success' => false,
        'message' => '',
        'file_name' => '',
        'file_path' => '',
        'file_type' => '',
        'file_size' => 0
    ];

    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result['message'] = 'Upload error occurred.';
        return $result;
    }

    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        $result['message'] = 'File size exceeds maximum limit of 5MB.';
        return $result;
    }

    // Get file extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    // Check allowed types
    $allowed = !empty($allowedTypes) ? $allowedTypes : ALLOWED_EXTENSIONS;
    if (!in_array($extension, $allowed)) {
        $result['message'] = 'File type not allowed. Allowed types: ' . implode(', ', $allowed);
        return $result;
    }

    // Create directory if not exists
    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }

    // Generate unique filename
    $newFileName = time() . '_' . uniqid() . '.' . $extension;
    $destination = $directory . '/' . $newFileName;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        // Convert absolute path to relative path for web access
        $publicPath = realpath(__DIR__ . '/../public/');
        $relativePath = str_replace($publicPath, '', realpath($destination));
        $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');
        
        $result['success'] = true;
        $result['message'] = 'File uploaded successfully.';
        $result['file_name'] = $file['name'];
        $result['file_path'] = $relativePath;
        $result['file_type'] = $extension;
        $result['file_size'] = $file['size'];
        $result['absolute_path'] = $destination; // Keep for file operations
    } else {
        $result['message'] = 'Failed to move uploaded file.';
    }

    return $result;
}

/**
 * Delete file
 */
function deleteFile(string $filePath): bool
{
    if (file_exists($filePath)) {
        return unlink($filePath);
    }
    return false;
}

/**
 * Get file size in human readable format
 */
function formatFileSize(int $bytes): string
{
    $units = ['B', 'KB', 'MB', 'GB'];
    $i = 0;

    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }

    return round($bytes, 2) . ' ' . $units[$i];
}

/**
 * Get month name from YYYY-MM format
 */
function getMonthName(string $yearMonth): string
{
    $date = DateTime::createFromFormat('Y-m', $yearMonth);
    return $date ? $date->format('F Y') : $yearMonth;
}

/**
 * Get current month in YYYY-MM format
 */
function currentMonth(): string
{
    return date('Y-m');
}

/**
 * Get months array for dropdown
 */
function getMonthsArray(int $months = 12): array
{
    $result = [];
    $date = new DateTime();

    for ($i = 0; $i < $months; $i++) {
        $key = $date->format('Y-m');
        $value = $date->format('F Y');
        $result[$key] = $value;
        $date->modify('-1 month');
    }

    return $result;
}

/**
 * Get days of week array
 */
function getDaysOfWeek(): array
{
    return [
        'Monday' => 'Monday',
        'Tuesday' => 'Tuesday',
        'Wednesday' => 'Wednesday',
        'Thursday' => 'Thursday',
        'Friday' => 'Friday',
        'Saturday' => 'Saturday',
        'Sunday' => 'Sunday'
    ];
}

/**
 * Truncate text
 */
function truncate(string $text, int $length = 100, string $suffix = '...'): string
{
    if (strlen($text) <= $length) {
        return $text;
    }

    return substr($text, 0, $length) . $suffix;
}

/**
 * Debug dump and die
 */
function dd(...$vars): void
{
    echo '<pre>';
    foreach ($vars as $var) {
        var_dump($var);
    }
    echo '</pre>';
    die();
}

/**
 * Check if request is POST
 */
function isPost(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Check if request is GET
 */
function isGet(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

/**
 * Get POST data
 */
function post(string $key, $default = null)
{
    return $_POST[$key] ?? $default;
}

/**
 * Get GET data
 */
function get(string $key, $default = null)
{
    return $_GET[$key] ?? $default;
}

/**
 * CSRF token field
 */
function csrfField(): string
{
    return Auth::csrfField();
}

/**
 * Get CSRF token
 */
function csrfToken(): string
{
    return Auth::csrfToken();
}
