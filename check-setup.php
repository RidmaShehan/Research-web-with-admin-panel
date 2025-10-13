<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Status - ModernSite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Inter', sans-serif;
        }
        .status-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
        }
        .status-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        .status-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }
        .status-item:last-child {
            border-bottom: none;
        }
        .status-success {
            color: #10b981;
        }
        .status-error {
            color: #ef4444;
        }
        .status-warning {
            color: #f59e0b;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="status-container">
            <div class="status-card">
                <h2 class="text-center mb-4">
                    <i class="bi bi-gear-fill me-2"></i>System Status Check
                </h2>
                
                <?php
                $checks = [];
                $all_good = true;
                
                // Check PHP version
                $php_version = phpversion();
                $php_ok = version_compare($php_version, '7.4.0', '>=');
                $checks[] = [
                    'name' => 'PHP Version',
                    'status' => $php_ok,
                    'message' => $php_version . ($php_ok ? ' ✓' : ' (Requires 7.4+)'),
                    'critical' => true
                ];
                
                // Check database connection
                $db_connected = false;
                $db_message = '';
                try {
                    require_once 'config/database.php';
                    $db_connected = true;
                    $db_message = 'Connected to ' . DB_NAME;
                } catch (Exception $e) {
                    $db_message = $e->getMessage();
                    $all_good = false;
                }
                $checks[] = [
                    'name' => 'Database Connection',
                    'status' => $db_connected,
                    'message' => $db_message,
                    'critical' => true
                ];
                
                // Check required tables
                if ($db_connected) {
                    $required_tables = ['admins', 'contact_messages', 'features', 'visitors', 'site_content'];
                    foreach ($required_tables as $table) {
                        $exists = tableExists($conn, $table);
                        $checks[] = [
                            'name' => "Table: $table",
                            'status' => $exists,
                            'message' => $exists ? 'Exists' : 'Missing',
                            'critical' => true
                        ];
                        if (!$exists) $all_good = false;
                    }
                    
                    // Check admin user
                    $result = $conn->query("SELECT COUNT(*) as count FROM admins");
                    $admin_count = $result ? $result->fetch_assoc()['count'] : 0;
                    $checks[] = [
                        'name' => 'Admin Users',
                        'status' => $admin_count > 0,
                        'message' => $admin_count . ' user(s)',
                        'critical' => false
                    ];
                    
                    // Check content
                    $result = $conn->query("SELECT COUNT(*) as count FROM site_content");
                    $content_count = $result ? $result->fetch_assoc()['count'] : 0;
                    $checks[] = [
                        'name' => 'Site Content',
                        'status' => $content_count > 0,
                        'message' => $content_count . ' item(s)',
                        'critical' => false
                    ];
                    
                    // Check features
                    $result = $conn->query("SELECT COUNT(*) as count FROM features");
                    $features_count = $result ? $result->fetch_assoc()['count'] : 0;
                    $checks[] = [
                        'name' => 'Features',
                        'status' => $features_count > 0,
                        'message' => $features_count . ' feature(s)',
                        'critical' => false
                    ];
                } else {
                    $all_good = false;
                }
                
                // Check writable directories
                $checks[] = [
                    'name' => 'Config Directory',
                    'status' => is_writable('config'),
                    'message' => is_writable('config') ? 'Writable' : 'Not writable',
                    'critical' => false
                ];
                
                // Display results
                foreach ($checks as $check) {
                    $icon = $check['status'] ? 'bi-check-circle-fill status-success' : 'bi-x-circle-fill status-error';
                    echo '<div class="status-item">';
                    echo '  <div><strong>' . htmlspecialchars($check['name']) . '</strong></div>';
                    echo '  <div><i class="bi ' . $icon . ' me-2"></i>' . htmlspecialchars($check['message']) . '</div>';
                    echo '</div>';
                }
                ?>
                
                <div class="mt-4 text-center">
                    <?php if ($all_good): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            <strong>All systems operational!</strong>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="index.php" class="btn btn-primary btn-lg">
                                <i class="bi bi-house me-2"></i>Go to Website
                            </a>
                            <a href="admin/login.php" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-shield-lock me-2"></i>Admin Login
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Setup Required!</strong>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="config/setup.php" class="btn btn-danger btn-lg">
                                <i class="bi bi-tools me-2"></i>Run Setup Script
                            </a>
                            <a href="CMS_GUIDE.md" class="btn btn-outline-secondary">
                                <i class="bi bi-book me-2"></i>Read Documentation
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="?" class="btn btn-light btn-sm">
                    <i class="bi bi-arrow-clockwise me-2"></i>Refresh Status
                </a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
