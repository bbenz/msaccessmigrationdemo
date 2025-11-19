<?php
/**
 * Common Functions
 */

/**
 * Sanitize input data
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Generate CSRF token
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Display alert message
 */
function show_alert($message, $type = 'info') {
    $alert_class = [
        'success' => 'alert-success',
        'error' => 'alert-danger',
        'warning' => 'alert-warning',
        'info' => 'alert-info'
    ];
    
    $class = $alert_class[$type] ?? 'alert-info';
    
    return "<div class='alert {$class} alert-dismissible fade show' role='alert'>
                {$message}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
}

/**
 * Get all tables from database
 */
function get_all_tables() {
    $pdo = get_db_connection();
    $stmt = $pdo->query("SHOW TABLES");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

/**
 * Get table data with pagination
 */
function get_table_data($table_name, $page = 1, $per_page = 50) {
    $pdo = get_db_connection();
    $offset = ($page - 1) * $per_page;
    
    // Get total count
    $count_stmt = $pdo->prepare("SELECT COUNT(*) FROM `{$table_name}`");
    $count_stmt->execute();
    $total = $count_stmt->fetchColumn();
    
    // Get data
    $stmt = $pdo->prepare("SELECT * FROM `{$table_name}` LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $data = $stmt->fetchAll();
    
    return [
        'data' => $data,
        'total' => $total,
        'page' => $page,
        'per_page' => $per_page,
        'total_pages' => ceil($total / $per_page)
    ];
}

/**
 * Get table columns
 */
function get_table_columns($table_name) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("DESCRIBE `{$table_name}`");
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Format date for display
 */
function format_date($date) {
    if (empty($date)) return '';
    return date('Y-m-d H:i:s', strtotime($date));
}

/**
 * Create pagination HTML
 */
function create_pagination($current_page, $total_pages, $base_url) {
    $html = '<nav><ul class="pagination">';
    
    // Previous
    $disabled = $current_page <= 1 ? 'disabled' : '';
    $prev_page = max(1, $current_page - 1);
    $html .= "<li class='page-item {$disabled}'><a class='page-link' href='{$base_url}&page={$prev_page}'>Previous</a></li>";
    
    // Page numbers
    for ($i = 1; $i <= $total_pages; $i++) {
        $active = $i == $current_page ? 'active' : '';
        $html .= "<li class='page-item {$active}'><a class='page-link' href='{$base_url}&page={$i}'>{$i}</a></li>";
    }
    
    // Next
    $disabled = $current_page >= $total_pages ? 'disabled' : '';
    $next_page = min($total_pages, $current_page + 1);
    $html .= "<li class='page-item {$disabled}'><a class='page-link' href='{$base_url}&page={$next_page}'>Next</a></li>";
    
    $html .= '</ul></nav>';
    return $html;
}
?>
