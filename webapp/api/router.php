<?php
/**
 * Simple REST API Router
 */

header('Content-Type: application/json');

// Load dependencies
require_once '../config/database.php';
require_once '../includes/functions.php';

// Get endpoint
$endpoint = $_GET['endpoint'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// Simple routing
switch ($endpoint) {
    case 'tables':
        handle_tables();
        break;
    
    case 'table':
        handle_table();
        break;
    
    case 'health':
        handle_health();
        break;
    
    default:
        echo json_encode([
            'error' => 'Unknown endpoint',
            'available_endpoints' => [
                '/api/router.php?endpoint=health',
                '/api/router.php?endpoint=tables',
                '/api/router.php?endpoint=table&name=TableName',
            ]
        ]);
        break;
}

/**
 * Health check endpoint
 */
function handle_health() {
    $db_status = test_db_connection();
    
    echo json_encode([
        'status' => 'ok',
        'database' => $db_status ? 'connected' : 'disconnected',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
}

/**
 * Get all tables
 */
function handle_tables() {
    try {
        $tables = get_all_tables();
        
        echo json_encode([
            'success' => true,
            'count' => count($tables),
            'tables' => $tables
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}

/**
 * Get table data
 */
function handle_table() {
    $table_name = $_GET['name'] ?? '';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 50;
    
    if (empty($table_name)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Table name is required'
        ]);
        return;
    }
    
    try {
        $tables = get_all_tables();
        
        if (!in_array($table_name, $tables)) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error' => 'Table not found'
            ]);
            return;
        }
        
        $result = get_table_data($table_name, $page, $per_page);
        
        echo json_encode([
            'success' => true,
            'table' => $table_name,
            'data' => $result['data'],
            'pagination' => [
                'page' => $result['page'],
                'per_page' => $result['per_page'],
                'total' => $result['total'],
                'total_pages' => $result['total_pages']
            ]
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}
?>
