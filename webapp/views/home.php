<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Migration - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2 text-center">
                <h1 class="display-4 mb-4">Welcome to Your Migrated Application</h1>
                <p class="lead">
                    This application has been migrated from Microsoft Access to a modern LAMP stack.
                </p>
                
                <div class="card mt-5">
                    <div class="card-body">
                        <h3 class="card-title">Technology Stack</h3>
                        <div class="row mt-4">
                            <div class="col-md-3">
                                <div class="tech-icon">🐧</div>
                                <h5>Linux</h5>
                                <p>Reliable OS</p>
                            </div>
                            <div class="col-md-3">
                                <div class="tech-icon">🪶</div>
                                <h5>Apache</h5>
                                <p>Web Server</p>
                            </div>
                            <div class="col-md-3">
                                <div class="tech-icon">🐬</div>
                                <h5>MySQL</h5>
                                <p>Database</p>
                            </div>
                            <div class="col-md-3">
                                <div class="tech-icon">🐘</div>
                                <h5>PHP</h5>
                                <p>Backend</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-5">
                    <?php if (is_logged_in()): ?>
                        <a href="index.php?page=dashboard" class="btn btn-primary btn-lg">Go to Dashboard</a>
                        <a href="index.php?page=logout" class="btn btn-outline-secondary btn-lg">Logout</a>
                    <?php else: ?>
                        <a href="index.php?page=login" class="btn btn-primary btn-lg">Login</a>
                    <?php endif; ?>
                </div>
                
                <div class="mt-5">
                    <h4>Features</h4>
                    <ul class="list-unstyled">
                        <li>✓ Responsive web interface</li>
                        <li>✓ RESTful API endpoints</li>
                        <li>✓ Secure authentication</li>
                        <li>✓ Data management tools</li>
                        <li>✓ Modern UI with Bootstrap</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
