<?php
$user = get_current_user();
$tables = get_all_tables();
$db_connected = test_db_connection();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Access Migration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h1 class="mb-4">Dashboard</h1>
                
                <div class="alert alert-info">
                    Welcome back, <strong><?php echo htmlspecialchars($user['username']); ?></strong>!
                </div>
                
                <!-- Database Status -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">Database Status</h5>
                                <div class="display-4 mb-3">
                                    <?php echo $db_connected ? '✓' : '✗'; ?>
                                </div>
                                <p class="card-text">
                                    <?php echo $db_connected ? 'Connected' : 'Disconnected'; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">Total Tables</h5>
                                <div class="display-4 mb-3"><?php echo count($tables); ?></div>
                                <p class="card-text">Migrated Tables</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">User Role</h5>
                                <div class="display-4 mb-3">
                                    <?php echo $user['role'] === 'admin' ? '👑' : '👤'; ?>
                                </div>
                                <p class="card-text"><?php echo ucfirst($user['role']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tables List -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Available Tables</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($tables)): ?>
                            <div class="alert alert-warning">
                                No tables found. Please import your data using the extraction script.
                            </div>
                        <?php else: ?>
                            <div class="list-group">
                                <?php foreach ($tables as $table): ?>
                                    <a href="index.php?page=data&table=<?php echo urlencode($table); ?>" 
                                       class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">📊 <?php echo htmlspecialchars($table); ?></h6>
                                            <small>View Data →</small>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="index.php?page=data" class="btn btn-primary">Browse Data</a>
                        <a href="api/router.php?endpoint=tables" class="btn btn-secondary" target="_blank">View API</a>
                        <a href="index.php?page=logout" class="btn btn-outline-danger">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
