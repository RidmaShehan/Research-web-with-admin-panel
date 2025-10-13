<?php
/**
 * Test Visitor View - Simulates what a regular visitor sees
 * This page IGNORES admin login and always shows visitor perspective
 */

// Don't start session - simulate fresh visitor
// session_start(); // Commented out to simulate visitor

require_once 'config/database.php';

// Check maintenance mode (no admin bypass)
$maintenance_active = false;
if (tableExists($conn, 'site_settings')) {
    $stmt = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'maintenance_mode'");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        $maintenance_row = $result->fetch_assoc();
        $stmt->close();
        
        if ($maintenance_row && $maintenance_row['setting_value'] == '1') {
            $maintenance_active = true;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor View Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-lg">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">
                    <i class="bi bi-binoculars me-2"></i>Visitor View Test
                </h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>This page simulates what a regular visitor (non-admin) sees</strong>
                </div>
                
                <h5 class="mb-3">Maintenance Mode Status:</h5>
                
                <?php if ($maintenance_active): ?>
                    <div class="alert alert-warning">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle fs-1 me-3"></i>
                            <div>
                                <h5 class="mb-1">🔴 Maintenance Mode is ACTIVE</h5>
                                <p class="mb-2">Regular visitors are currently seeing the maintenance page.</p>
                                <p class="mb-0 small">When visitors go to <code>index.php</code>, they get redirected to <code>maintenance.php</code></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <a href="maintenance.php" class="btn btn-warning btn-lg" target="_blank">
                            <i class="bi bi-eye me-2"></i>View Maintenance Page (What Visitors See)
                        </a>
                        <a href="admin/settings.php" class="btn btn-outline-primary">
                            <i class="bi bi-gear me-2"></i>Go to Settings to Disable
                        </a>
                    </div>
                    
                <?php else: ?>
                    <div class="alert alert-success">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle fs-1 me-3"></i>
                            <div>
                                <h5 class="mb-1">🟢 Site is LIVE</h5>
                                <p class="mb-2">Maintenance mode is currently disabled.</p>
                                <p class="mb-0 small">Visitors can access the site normally at <code>index.php</code></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <a href="index.php" class="btn btn-success btn-lg" target="_blank">
                            <i class="bi bi-eye me-2"></i>View Live Site (What Visitors See)
                        </a>
                        <a href="admin/settings.php" class="btn btn-outline-primary">
                            <i class="bi bi-gear me-2"></i>Go to Settings to Enable Maintenance
                        </a>
                    </div>
                <?php endif; ?>
                
                <hr class="my-4">
                
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="card-title"><i class="bi bi-lightbulb me-2"></i>Testing Tips:</h6>
                        <ul class="mb-0 small">
                            <li><strong>As Admin:</strong> You can always view the site normally (maintenance doesn't affect you)</li>
                            <li><strong>As Visitor:</strong> Use incognito mode or this test page to see visitor perspective</li>
                            <li><strong>Quick Test:</strong> Enable maintenance → Open incognito → Visit site → See maintenance page</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</body>
</html>
<?php
$conn->close();
?>

