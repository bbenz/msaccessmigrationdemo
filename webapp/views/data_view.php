<?php
$table = $_GET['table'] ?? null;
$page = isset($_GET['pg']) ? (int)$_GET['pg'] : 1;
$tables = get_all_tables();

if ($table && in_array($table, $tables)) {
    $result = get_table_data($table, $page);
    $columns = get_table_columns($table);
} else {
    $result = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data View - Access Migration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-md-2">
                <!-- Sidebar with table list -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Tables</h6>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php foreach ($tables as $t): ?>
                            <a href="index.php?page=data&table=<?php echo urlencode($t); ?>" 
                               class="list-group-item list-group-item-action <?php echo $t === $table ? 'active' : ''; ?>">
                                <?php echo htmlspecialchars($t); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <a href="index.php?page=dashboard" class="btn btn-secondary btn-sm mt-3 w-100">← Back to Dashboard</a>
            </div>
            
            <div class="col-md-10">
                <?php if (!$table): ?>
                    <div class="alert alert-info">
                        Please select a table from the sidebar to view its data.
                    </div>
                <?php elseif ($result): ?>
                    <h2>Table: <?php echo htmlspecialchars($table); ?></h2>
                    
                    <div class="mb-3">
                        <span class="badge bg-primary">
                            Total Records: <?php echo $result['total']; ?>
                        </span>
                        <span class="badge bg-secondary">
                            Page <?php echo $result['page']; ?> of <?php echo $result['total_pages']; ?>
                        </span>
                    </div>
                    
                    <?php if (empty($result['data'])): ?>
                        <div class="alert alert-warning">
                            No data found in this table.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <?php foreach (array_keys($result['data'][0]) as $col): ?>
                                            <th><?php echo htmlspecialchars($col); ?></th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($result['data'] as $row): ?>
                                        <tr>
                                            <?php foreach ($row as $value): ?>
                                                <td><?php echo htmlspecialchars($value ?? ''); ?></td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <?php if ($result['total_pages'] > 1): ?>
                            <div class="mt-3">
                                <?php echo create_pagination($result['page'], $result['total_pages'], 
                                    "index.php?page=data&table=" . urlencode($table)); ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <!-- Table Info -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h6 class="mb-0">Table Structure</h6>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Column</th>
                                        <th>Type</th>
                                        <th>Null</th>
                                        <th>Key</th>
                                        <th>Default</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($columns as $col): ?>
                                        <tr>
                                            <td><code><?php echo htmlspecialchars($col['Field']); ?></code></td>
                                            <td><?php echo htmlspecialchars($col['Type']); ?></td>
                                            <td><?php echo $col['Null']; ?></td>
                                            <td><?php echo $col['Key']; ?></td>
                                            <td><?php echo htmlspecialchars($col['Default'] ?? 'NULL'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
