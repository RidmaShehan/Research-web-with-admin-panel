<!-- Top Bar -->
<div class="topbar">
    <button class="btn btn-link text-dark" id="sidebarToggle">
        <i class="bi bi-list fs-4"></i>
    </button>
    
    <div class="d-flex align-items-center gap-3">
        <?php
        // Check maintenance mode status for topbar indicator
        $topbar_maintenance = false;
        if (isset($conn) && tableExists($conn, 'site_settings')) {
            $stmt = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'maintenance_mode'");
            if ($stmt) {
                $stmt->execute();
                $result = $stmt->get_result();
                $maint_row = $result->fetch_assoc();
                $stmt->close();
                if ($maint_row && $maint_row['setting_value'] == '1') {
                    $topbar_maintenance = true;
                }
            }
        }
        
        if ($topbar_maintenance):
        ?>
        <div class="badge bg-warning text-dark px-3 py-2 animate-pulse" style="animation: pulse 2s infinite;">
            <i class="bi bi-exclamation-triangle me-1"></i>
            <strong>Maintenance Mode Active</strong>
        </div>
        <style>
            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.7; }
            }
        </style>
        <?php endif; ?>
        
        <a href="../index.php" class="btn btn-outline-primary btn-sm" target="_blank">
            <i class="bi bi-eye me-1"></i>View Site
        </a>
        
        <div class="dropdown">
            <button class="btn btn-link text-dark dropdown-toggle text-decoration-none" type="button" data-bs-toggle="dropdown">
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

