<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

// Get statistics with error handling
try {
    $result = $conn->query("SELECT COUNT(*) as count FROM contact_messages");
    $total_messages = $result ? $result->fetch_assoc()['count'] : 0;
    
    $result = $conn->query("SELECT COUNT(*) as count FROM features");
    $total_features = $result ? $result->fetch_assoc()['count'] : 0;
    
    $result = $conn->query("SELECT COUNT(*) as count FROM visitors");
    $total_visitors = $result ? $result->fetch_assoc()['count'] : 0;
} catch (Exception $e) {
    $total_messages = 0;
    $total_features = 0;
    $total_visitors = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ModernSite</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="css/admin-style.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h4 class="mb-0"><i class="bi bi-hexagon-fill me-2"></i>ModernSite</h4>
            <p class="text-muted small mb-0">Admin Panel</p>
        </div>
        
        <ul class="sidebar-menu">
            <li class="active">
                <a href="dashboard.php">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="messages.php">
                    <i class="bi bi-envelope"></i>
                    <span>Messages</span>
                    <span class="badge">New</span>
                </a>
            </li>
            <li>
                <a href="features.php">
                    <i class="bi bi-stars"></i>
                    <span>Features</span>
                </a>
            </li>
            <li>
                <a href="content.php">
                    <i class="bi bi-file-text"></i>
                    <span>Content</span>
                </a>
            </li>
            <li>
                <a href="settings.php">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>
            </li>
        </ul>
        
        <div class="sidebar-footer">
            <a href="logout.php" class="btn btn-logout">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <button class="btn btn-link text-dark" id="sidebarToggle">
                <i class="bi bi-list fs-4"></i>
            </button>
            
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <button class="btn btn-link text-dark dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5"></i>
                        <span class="ms-2"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="settings.php"><i class="bi bi-gear me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Dashboard Content -->
        <div class="content-area">
            <div class="page-header">
                <h2 class="fw-bold">Dashboard</h2>
                <p class="text-muted">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-primary">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="mb-0"><?php echo $total_messages; ?></h3>
                            <p class="text-muted mb-0">Total Messages</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-success">
                            <i class="bi bi-stars"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="mb-0"><?php echo $total_features; ?></h3>
                            <p class="text-muted mb-0">Features</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-warning">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="mb-0"><?php echo $total_visitors; ?></h3>
                            <p class="text-muted mb-0">Visitors</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-danger">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <div class="stat-content">
                            <h3 class="mb-0">98.5%</h3>
                            <p class="text-muted mb-0">Uptime</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Recent Messages</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Subject</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        try {
                                            $messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
                                            if ($messages && $messages->num_rows > 0) {
                                                while ($msg = $messages->fetch_assoc()) {
                                                    echo "<tr>";
                                                    echo "<td>" . htmlspecialchars($msg['name']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($msg['email']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($msg['subject']) . "</td>";
                                                    echo "<td>" . date('M d, Y', strtotime($msg['created_at'])) . "</td>";
                                                    echo "<td><a href='messages.php?id=" . $msg['id'] . "' class='btn btn-sm btn-primary'>View</a></td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='5' class='text-center text-muted'>No messages yet</td></tr>";
                                            }
                                        } catch (Exception $e) {
                                            echo "<tr><td colspan='5' class='text-center text-danger'>Error loading messages</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="features.php?action=add" class="btn btn-outline-primary">
                                    <i class="bi bi-plus-circle me-2"></i>Add New Feature
                                </a>
                                <a href="content.php" class="btn btn-outline-success">
                                    <i class="bi bi-file-text me-2"></i>Edit Content
                                </a>
                                <a href="messages.php" class="btn btn-outline-info">
                                    <i class="bi bi-envelope me-2"></i>View All Messages
                                </a>
                                <a href="settings.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-gear me-2"></i>Site Settings
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>System Info</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <strong>PHP Version:</strong> <?php echo phpversion(); ?>
                                </li>
                                <li class="mb-2">
                                    <strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?>
                                </li>
                                <li class="mb-2">
                                    <strong>Last Login:</strong> <?php echo date('M d, Y H:i'); ?>
                                </li>
                            </ul>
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

