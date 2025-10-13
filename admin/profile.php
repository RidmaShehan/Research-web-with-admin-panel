<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

// Get admin info
$username = $_SESSION['admin_username'];
$stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();
$stmt->close();

// Get activity stats
$total_messages = $conn->query("SELECT COUNT(*) as count FROM contact_messages")->fetch_assoc()['count'];
$total_features = $conn->query("SELECT COUNT(*) as count FROM features")->fetch_assoc()['count'];
$total_visitors = $conn->query("SELECT COUNT(*) as count FROM visitors")->fetch_assoc()['count'];

// Get recent activity
$recent_messages = $conn->query("SELECT created_at FROM contact_messages ORDER BY created_at DESC LIMIT 1")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Admin Panel</title>
    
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
                <h2 class="fw-bold">My Profile</h2>
                <p class="text-muted">View your account information and activity</p>
            </div>
            
            <div class="row g-4">
                <!-- Profile Card -->
                <div class="col-lg-4">
                    <div class="card text-center">
                        <div class="card-body py-5">
                            <div class="mb-4">
                                <i class="bi bi-person-circle display-1 text-primary"></i>
                            </div>
                            <h3 class="mb-1"><?php echo htmlspecialchars($admin['username']); ?></h3>
                            <p class="text-muted mb-3"><?php echo htmlspecialchars($admin['email']); ?></p>
                            <span class="badge bg-success mb-4">Administrator</span>
                            
                            <hr>
                            
                            <div class="d-grid gap-2">
                                <a href="settings.php" class="btn btn-primary">
                                    <i class="bi bi-gear me-2"></i>Edit Settings
                                </a>
                                <a href="settings.php#password" class="btn btn-outline-secondary">
                                    <i class="bi bi-key me-2"></i>Change Password
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Profile Details -->
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Account Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-4 fw-bold">Username:</div>
                                <div class="col-md-8"><?php echo htmlspecialchars($admin['username']); ?></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4 fw-bold">Email:</div>
                                <div class="col-md-8"><?php echo htmlspecialchars($admin['email']); ?></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4 fw-bold">Role:</div>
                                <div class="col-md-8"><span class="badge bg-primary">Administrator</span></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4 fw-bold">Member Since:</div>
                                <div class="col-md-8"><?php echo date('F j, Y', strtotime($admin['created_at'])); ?></div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 fw-bold">Last Activity:</div>
                                <div class="col-md-8"><?php echo date('F j, Y g:i A'); ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Activity Overview -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-activity me-2"></i>Activity Overview</h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-4 mb-3 mb-md-0">
                                    <div class="p-3">
                                        <i class="bi bi-envelope fs-1 text-primary mb-2"></i>
                                        <h3 class="mb-0"><?php echo $total_messages; ?></h3>
                                        <p class="text-muted mb-0">Total Messages</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3 mb-md-0">
                                    <div class="p-3">
                                        <i class="bi bi-stars fs-1 text-success mb-2"></i>
                                        <h3 class="mb-0"><?php echo $total_features; ?></h3>
                                        <p class="text-muted mb-0">Features Created</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3">
                                        <i class="bi bi-people fs-1 text-warning mb-2"></i>
                                        <h3 class="mb-0"><?php echo $total_visitors; ?></h3>
                                        <p class="text-muted mb-0">Site Visitors</p>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if ($recent_messages): ?>
                            <hr>
                            <div class="text-center text-muted">
                                <small>Last message received: <?php echo date('F j, Y g:i A', strtotime($recent_messages['created_at'])); ?></small>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Access -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-lightning-charge me-2"></i>Quick Access</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3 mb-md-0">
                            <a href="dashboard.php" class="text-decoration-none">
                                <div class="text-center p-3 border rounded hover-shadow">
                                    <i class="bi bi-speedometer2 fs-1 text-primary mb-2"></i>
                                    <p class="mb-0 fw-bold">Dashboard</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3 mb-md-0">
                            <a href="content.php" class="text-decoration-none">
                                <div class="text-center p-3 border rounded hover-shadow">
                                    <i class="bi bi-file-text fs-1 text-success mb-2"></i>
                                    <p class="mb-0 fw-bold">Edit Content</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3 mb-md-0">
                            <a href="messages.php" class="text-decoration-none">
                                <div class="text-center p-3 border rounded hover-shadow">
                                    <i class="bi bi-envelope fs-1 text-info mb-2"></i>
                                    <p class="mb-0 fw-bold">Messages</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="../index.php" target="_blank" class="text-decoration-none">
                                <div class="text-center p-3 border rounded hover-shadow">
                                    <i class="bi bi-eye fs-1 text-secondary mb-2"></i>
                                    <p class="mb-0 fw-bold">View Site</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/admin-script.js"></script>
</body>
</html>

