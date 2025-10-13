<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h4 class="mb-0"><i class="bi bi-hexagon-fill me-2"></i>ModernSite</h4>
        <p class="text-muted small mb-0">Admin Panel</p>
    </div>
    
    <ul class="sidebar-menu">
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="dashboard.php">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'messages.php' ? 'active' : ''; ?>">
            <a href="messages.php">
                <i class="bi bi-envelope"></i>
                <span>Messages</span>
            </a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'features.php' ? 'active' : ''; ?>">
            <a href="features.php">
                <i class="bi bi-stars"></i>
                <span>Features</span>
            </a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'content.php' ? 'active' : ''; ?>">
            <a href="content.php">
                <i class="bi bi-file-text"></i>
                <span>Content</span>
            </a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'gallery.php' ? 'active' : ''; ?>">
            <a href="gallery.php">
                <i class="bi bi-images"></i>
                <span>Gallery</span>
            </a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'research.php' ? 'active' : ''; ?>">
            <a href="research.php">
                <i class="bi bi-journal-text"></i>
                <span>Research</span>
            </a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'team.php' ? 'active' : ''; ?>">
            <a href="team.php">
                <i class="bi bi-people"></i>
                <span>Team</span>
            </a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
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

