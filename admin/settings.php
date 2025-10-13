<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

$success = '';
$error = '';

// Handle password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Get current admin info
    $username = $_SESSION['admin_username'];
    $stmt = $conn->prepare("SELECT password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    $stmt->close();
    
    if (password_verify($current_password, $admin['password'])) {
        if ($new_password === $confirm_password) {
            if (strlen($new_password) >= 6) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE admins SET password = ? WHERE username = ?");
                $stmt->bind_param("ss", $hashed, $username);
                
                if ($stmt->execute()) {
                    $success = 'Password changed successfully!';
                } else {
                    $error = 'Error updating password';
                }
                $stmt->close();
            } else {
                $error = 'New password must be at least 6 characters long';
            }
        } else {
            $error = 'New passwords do not match';
        }
    } else {
        $error = 'Current password is incorrect';
    }
}

// Handle site settings update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_settings'])) {
    $admin_email = trim($_POST['admin_email']);
    
    $username = $_SESSION['admin_username'];
    $stmt = $conn->prepare("UPDATE admins SET email = ? WHERE username = ?");
    $stmt->bind_param("ss", $admin_email, $username);
    
    if ($stmt->execute()) {
        $success = 'Settings updated successfully!';
    } else {
        $error = 'Error updating settings';
    }
    $stmt->close();
}

// Get current admin info
$username = $_SESSION['admin_username'];
$stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$admin_info = $result->fetch_assoc();
$stmt->close();

// Get database stats
$db_size = $conn->query("SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size FROM information_schema.TABLES WHERE table_schema = '" . DB_NAME . "'")->fetch_assoc()['size'];

// Get maintenance mode status
$maintenance_mode = false;
if (tableExists($conn, 'site_settings')) {
    $stmt = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'maintenance_mode'");
    $stmt->execute();
    $result = $stmt->get_result();
    $maintenance_row = $result->fetch_assoc();
    $stmt->close();
    if ($maintenance_row) {
        $maintenance_mode = $maintenance_row['setting_value'] == '1';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        
        <div class="content-area">
            <div class="page-header">
                <h2 class="fw-bold">Settings</h2>
                <p class="text-muted">Manage your account and site settings</p>
            </div>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <div class="row g-4">
                <!-- Account Settings -->
                <div class="col-lg-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-person-gear me-2"></i>Account Settings</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Username</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($admin_info['username']); ?>" disabled>
                                    <small class="text-muted">Username cannot be changed</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Email</label>
                                    <input type="email" class="form-control" name="admin_email" 
                                           value="<?php echo htmlspecialchars($admin_info['email']); ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Member Since</label>
                                    <input type="text" class="form-control" 
                                           value="<?php echo date('F j, Y', strtotime($admin_info['created_at'])); ?>" disabled>
                                </div>
                                
                                <button type="submit" name="update_settings" class="btn btn-primary">
                                    <i class="bi bi-save me-2"></i>Save Changes
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Change Password -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Change Password</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Current Password</label>
                                    <input type="password" class="form-control" name="current_password" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">New Password</label>
                                    <input type="password" class="form-control" name="new_password" minlength="6" required>
                                    <small class="text-muted">Minimum 6 characters</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Confirm New Password</label>
                                    <input type="password" class="form-control" name="confirm_password" minlength="6" required>
                                </div>
                                
                                <button type="submit" name="change_password" class="btn btn-danger">
                                    <i class="bi bi-key me-2"></i>Change Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- System Information -->
                <div class="col-lg-6">
                    <!-- Site Maintenance -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-tools me-2"></i>Site Maintenance</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h6 class="mb-1">Maintenance Mode</h6>
                                    <p class="text-muted mb-0 small">
                                        <?php if ($maintenance_mode): ?>
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-exclamation-triangle me-1"></i>Currently Active
                                            </span>
                                            <br>
                                            <small>Visitors see a maintenance page. Admins can still access the site.</small>
                                        <?php else: ?>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle me-1"></i>Site is Live
                                            </span>
                                            <br>
                                            <small>Enable this to show a maintenance page to visitors.</small>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div class="form-check form-switch" style="font-size: 1.5rem;">
                                    <input class="form-check-input" type="checkbox" id="maintenanceToggle" 
                                           <?php echo $maintenance_mode ? 'checked' : ''; ?>
                                           onchange="toggleMaintenance()">
                                </div>
                            </div>
                            
                            <?php if ($maintenance_mode): ?>
                            <!-- Live Preview Notice -->
                            <div class="alert alert-warning mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="bi bi-eye me-2"></i>
                                        <strong>Maintenance mode is active!</strong>
                                        <br>
                                        <small>Visitors are seeing the maintenance page right now.</small>
                                    </div>
                                    <button class="btn btn-sm btn-outline-warning" onclick="showMaintenancePreview()">
                                        <i class="bi bi-window me-1"></i>Preview Page
                                    </button>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <hr>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="text-muted small">
                                    <i class="bi bi-info-circle me-2"></i>
                                    <span>You can still access the admin panel when maintenance is active.</span>
                                </div>
                                <button class="btn btn-sm btn-outline-secondary" onclick="showMaintenancePreview()">
                                    <i class="bi bi-eye me-1"></i>View Maintenance Page
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>System Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold">PHP Version:</td>
                                            <td><?php echo phpversion(); ?></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Server Software:</td>
                                            <td><?php echo $_SERVER['SERVER_SOFTWARE']; ?></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Database:</td>
                                            <td><?php echo DB_NAME; ?></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Database Size:</td>
                                            <td><?php echo $db_size ? $db_size . ' MB' : 'N/A'; ?></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Server Time:</td>
                                            <td><?php echo date('F j, Y g:i A'); ?></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Max Upload Size:</td>
                                            <td><?php echo ini_get('upload_max_filesize'); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-tools me-2"></i>Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="content.php" class="btn btn-outline-primary">
                                    <i class="bi bi-file-text me-2"></i>Edit Website Content
                                </a>
                                <a href="features.php" class="btn btn-outline-success">
                                    <i class="bi bi-stars me-2"></i>Manage Features
                                </a>
                                <a href="messages.php" class="btn btn-outline-info">
                                    <i class="bi bi-envelope me-2"></i>View Messages
                                </a>
                                <a href="../index.php" target="_blank" class="btn btn-outline-secondary">
                                    <i class="bi bi-eye me-2"></i>View Website
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Danger Zone -->
            <div class="card border-danger mt-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Danger Zone</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3 pb-3 border-bottom">
                        <div class="col-md-8">
                            <h6><i class="bi bi-arrow-counterclockwise me-2"></i>Reset Site to Defaults</h6>
                            <p class="text-muted mb-0">Restore all site content (text, images, features) to default values. This will not affect your admin account or settings.</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-outline-warning" onclick="resetToDefaults()">
                                <i class="bi bi-arrow-counterclockwise me-2"></i>Reset to Defaults
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8">
                            <h6><i class="bi bi-trash me-2"></i>Clear All Visitor Data</h6>
                            <p class="text-muted mb-0">This will permanently delete all visitor tracking data. This action cannot be undone.</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-outline-danger" onclick="clearVisitors()">
                                <i class="bi bi-trash me-2"></i>Clear Visitors
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/admin-script.js"></script>
    <script>
        function clearVisitors() {
            if (confirm('Are you sure you want to clear all visitor data? This cannot be undone.')) {
                fetch('api/clear-visitors.php', {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Visitor data cleared successfully');
                        location.reload();
                    } else {
                        alert('Error clearing visitor data');
                    }
                });
            }
        }
        
        function toggleMaintenance() {
            const toggle = document.getElementById('maintenanceToggle');
            const isEnabled = toggle.checked;
            
            const message = isEnabled 
                ? 'Are you sure you want to enable maintenance mode? Visitors will see a maintenance page.'
                : 'Are you sure you want to disable maintenance mode? The site will become accessible to visitors.';
            
            if (confirm(message)) {
                fetch('api/toggle-maintenance.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    }
                })
                .then(response => {
                    // Check if response is ok
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.text(); // Get as text first
                })
                .then(text => {
                    console.log('Response text:', text); // Debug log
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('Invalid JSON:', text);
                        throw new Error('Server returned invalid JSON: ' + text);
                    }
                })
                .then(data => {
                    if (data.success) {
                        const alertClass = data.enabled ? 'warning' : 'success';
                        const icon = data.enabled ? 'exclamation-triangle' : 'check-circle';
                        
                        // Show success message
                        const alertDiv = document.createElement('div');
                        alertDiv.className = `alert alert-${alertClass} alert-dismissible fade show`;
                        alertDiv.innerHTML = `
                            <i class="bi bi-${icon} me-2"></i>${data.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        `;
                        
                        const pageHeader = document.querySelector('.page-header');
                        pageHeader.parentNode.insertBefore(alertDiv, pageHeader.nextSibling);
                        
                        // Reload after short delay to update UI
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        alert('Error: ' + (data.message || 'Unknown error'));
                        console.error('API Error:', data);
                        toggle.checked = !isEnabled; // Revert toggle
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    alert('Error toggling maintenance mode: ' + error.message);
                    toggle.checked = !isEnabled; // Revert toggle
                });
            } else {
                toggle.checked = !isEnabled; // Revert toggle
            }
        }
        
        function showMaintenancePreview() {
            // Open maintenance page in a modal or new window
            const width = 1000;
            const height = 700;
            const left = (screen.width / 2) - (width / 2);
            const top = (screen.height / 2) - (height / 2);
            
            window.open(
                '../maintenance.php', 
                'MaintenancePreview',
                `width=${width},height=${height},top=${top},left=${left},resizable=yes,scrollbars=yes`
            );
        }
        
        function resetToDefaults() {
            if (confirm('⚠️ WARNING: This will reset ALL site content to default values!\n\nThis includes:\n• All text content (hero, about, contact, etc.)\n• Uploaded images (logo, hero image)\n• All features\n\nYour admin account and settings will NOT be affected.\n\nAre you sure you want to continue?')) {
                if (confirm('This action cannot be undone. Are you absolutely sure?')) {
                    fetch('api/reset-defaults.php', {
                        method: 'POST'
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ ' + data.message);
                            location.reload();
                        } else {
                            alert('❌ Error: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('❌ Error resetting to defaults');
                    });
                }
            }
        }
    </script>
</body>
</html>

