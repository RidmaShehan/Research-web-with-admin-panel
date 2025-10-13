<?php
/**
 * Diagnostic script for maintenance mode
 * Visit this page to check if everything is set up correctly
 */

session_start();

// Check if admin is logged in
$logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

require_once '../../config/database.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Mode Diagnostics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-tools me-2"></i>Maintenance Mode Diagnostics</h4>
            </div>
            <div class="card-body">
                <h5>System Check</h5>
                
                <?php
                $checks = [];
                
                // Check 1: Admin logged in
                $checks[] = [
                    'name' => 'Admin Authentication',
                    'status' => $logged_in,
                    'message' => $logged_in ? 'Admin is logged in' : 'Not logged in as admin',
                    'fix' => 'Please log in to the admin panel first'
                ];
                
                // Check 2: Database connection
                $checks[] = [
                    'name' => 'Database Connection',
                    'status' => isset($conn) && $conn->ping(),
                    'message' => isset($conn) && $conn->ping() ? 'Connected to database: ' . DB_NAME : 'Database connection failed',
                    'fix' => 'Check your database credentials in config/database.php'
                ];
                
                // Check 3: site_settings table exists
                $table_exists = false;
                if (isset($conn)) {
                    $table_exists = tableExists($conn, 'site_settings');
                }
                
                $checks[] = [
                    'name' => 'Site Settings Table',
                    'status' => $table_exists,
                    'message' => $table_exists ? 'site_settings table exists' : 'site_settings table not found',
                    'fix' => 'Run config/setup.php to create the table, or the API will auto-create it'
                ];
                
                // Check 4: Get current maintenance mode value
                $maintenance_status = 'Unknown';
                $maintenance_check = false;
                if ($table_exists) {
                    try {
                        $stmt = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'maintenance_mode'");
                        if ($stmt) {
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $row = $result->fetch_assoc();
                            $stmt->close();
                            
                            if ($row) {
                                $maintenance_status = $row['setting_value'] == '1' ? 'ENABLED' : 'DISABLED';
                                $maintenance_check = true;
                            } else {
                                $maintenance_status = 'Not set (will default to disabled)';
                                $maintenance_check = true;
                            }
                        }
                    } catch (Exception $e) {
                        $maintenance_status = 'Error: ' . $e->getMessage();
                    }
                }
                
                $checks[] = [
                    'name' => 'Maintenance Mode Status',
                    'status' => $maintenance_check,
                    'message' => 'Current status: ' . $maintenance_status,
                    'fix' => 'Toggle it from the Settings page'
                ];
                
                // Check 5: API file exists
                $api_file = '../../admin/api/toggle-maintenance.php';
                $api_exists = file_exists(__DIR__ . '/toggle-maintenance.php');
                
                $checks[] = [
                    'name' => 'API Endpoint',
                    'status' => $api_exists,
                    'message' => $api_exists ? 'toggle-maintenance.php exists' : 'API file not found',
                    'fix' => 'Ensure toggle-maintenance.php is in admin/api/ folder'
                ];
                
                // Check 6: Maintenance page exists
                $maintenance_page = file_exists(__DIR__ . '/../../maintenance.php');
                
                $checks[] = [
                    'name' => 'Maintenance Page',
                    'status' => $maintenance_page,
                    'message' => $maintenance_page ? 'maintenance.php exists' : 'Maintenance page not found',
                    'fix' => 'Create maintenance.php in the root directory'
                ];
                
                // Display results
                foreach ($checks as $check) {
                    $badge_class = $check['status'] ? 'success' : 'danger';
                    $icon = $check['status'] ? 'check-circle-fill' : 'x-circle-fill';
                    
                    echo '<div class="alert alert-' . $badge_class . ' d-flex align-items-center" role="alert">';
                    echo '<i class="bi bi-' . $icon . ' me-3 fs-4"></i>';
                    echo '<div>';
                    echo '<strong>' . $check['name'] . ':</strong> ' . $check['message'];
                    if (!$check['status'] && isset($check['fix'])) {
                        echo '<br><small>Fix: ' . $check['fix'] . '</small>';
                    }
                    echo '</div>';
                    echo '</div>';
                }
                
                // Overall status
                $all_good = array_reduce($checks, function($carry, $item) {
                    return $carry && $item['status'];
                }, true);
                
                echo '<hr>';
                if ($all_good) {
                    echo '<div class="alert alert-success">';
                    echo '<i class="bi bi-check-circle-fill me-2"></i>';
                    echo '<strong>All checks passed!</strong> Maintenance mode should work correctly.';
                    echo '</div>';
                } else {
                    echo '<div class="alert alert-warning">';
                    echo '<i class="bi bi-exclamation-triangle me-2"></i>';
                    echo '<strong>Some issues found.</strong> Please fix the issues above.';
                    echo '</div>';
                }
                ?>
                
                <div class="mt-4">
                    <a href="../settings.php" class="btn btn-primary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Settings
                    </a>
                    <?php if (!$table_exists): ?>
                    <a href="../../config/setup.php" class="btn btn-warning" target="_blank">
                        <i class="bi bi-tools me-2"></i>Run Setup
                    </a>
                    <?php endif; ?>
                    <button onclick="location.reload()" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise me-2"></i>Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
if (isset($conn)) {
    $conn->close();
}
?>

