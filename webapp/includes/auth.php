<?php
/**
 * Authentication Functions
 */

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Login user
 * NOTE: This is a simple implementation. In production, use proper password hashing!
 */
function login($username, $password) {
    $pdo = get_db_connection();
    
    // Check if users table exists, if not use demo credentials
    $tables = get_all_tables();
    
    if (!in_array('users', $tables)) {
        // Demo login (remove in production!)
        if ($username === 'admin' && $password === 'admin123') {
            $_SESSION['user_id'] = 1;
            $_SESSION['username'] = 'admin';
            $_SESSION['role'] = 'admin';
            return true;
        }
        return false;
    }
    
    // Real database authentication
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'] ?? 'user';
        return true;
    }
    
    return false;
}

/**
 * Logout user
 */
function logout() {
    session_destroy();
    session_start();
}

/**
 * Get current user
 */
function get_current_user() {
    if (!is_logged_in()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'role' => $_SESSION['role'] ?? 'user'
    ];
}

/**
 * Check if user has role
 */
function has_role($role) {
    if (!is_logged_in()) {
        return false;
    }
    
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}
?>
