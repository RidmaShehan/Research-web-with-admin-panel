<?php
// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Start session to check if user is admin
session_start();

// Include database connection
require_once 'config/database.php';

// Check if required tables exist
$tables_exist = tableExists($conn, 'site_content') && tableExists($conn, 'features');

if (!$tables_exist) {
    header('Location: config/setup.php');
    exit;
}

// Check maintenance mode (bypass for logged-in admins)
$is_admin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

if (!$is_admin && tableExists($conn, 'site_settings')) {
    $stmt = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'maintenance_mode'");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        $maintenance_row = $result->fetch_assoc();
        $stmt->close();
        
        if ($maintenance_row && $maintenance_row['setting_value'] == '1') {
            header('Location: maintenance.php');
            exit;
        }
    }
}

// Function to get content with fallback
function getContent($key, $conn, $default = '') {
    try {
        $stmt = $conn->prepare("SELECT content_value FROM site_content WHERE content_key = ?");
        if (!$stmt) {
            return $default;
        }
        $stmt->bind_param("s", $key);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row ? htmlspecialchars($row['content_value']) : $default;
    } catch (Exception $e) {
        return $default;
    }
}

// Get research items
$research_items = [];
try {
    if (tableExists($conn, 'research')) {
        $research_result = $conn->query("SELECT * FROM research ORDER BY publish_date DESC, created_at DESC");
        if ($research_result) {
            while ($row = $research_result->fetch_assoc()) {
                $research_items[] = $row;
            }
        }
    }
} catch (Exception $e) {
    // Continue with empty research
}

$site_title = getContent('site_title', $conn, 'ModernSite');
$site_logo = getContent('site_logo', $conn, '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Research & Publications - <?php echo $site_title; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <?php if (!empty($site_logo)): ?>
                    <img src="<?php echo htmlspecialchars($site_logo); ?>" alt="<?php echo htmlspecialchars($site_title); ?>" style="height: 40px; margin-right: 10px;">
                <?php else: ?>
                    <i class="bi bi-hexagon-fill me-2"></i>
                <?php endif; ?>
                <?php echo $site_title; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="research-page.php">Research</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="team-page.php">Team</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="hero-section" style="min-height: 40vh; padding-top: 120px;">
        <div class="container">
            <div class="row align-items-center text-white text-center">
                <div class="col-12" data-aos="fade-up">
                    <h1 class="display-2 fw-bold mb-4">Research & Publications</h1>
                    <p class="lead">Explore our latest research, findings, and academic contributions</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Research Section -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <?php if (empty($research_items)): ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-journal-text" style="font-size: 5rem;"></i>
                    <p class="mt-3 lead">No research items to display yet.</p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($research_items as $item): ?>
                        <div class="col-md-6 col-lg-12" data-aos="fade-up">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="row g-0">
                                    <div class="col-md-3">
                                        <?php if (!empty($item['image_path'])): ?>
                                            <img src="<?php echo htmlspecialchars($item['image_path']); ?>" 
                                                 class="img-fluid h-100 w-100" 
                                                 alt="<?php echo htmlspecialchars($item['title']); ?>"
                                                 style="object-fit: cover; min-height: 300px;">
                                        <?php else: ?>
                                            <div class="bg-gradient h-100 d-flex align-items-center justify-content-center" 
                                                 style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 300px;">
                                                <i class="bi bi-journal-text text-white" style="font-size: 4rem;"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="card-body p-4">
                                            <h3 class="card-title mb-3"><?php echo htmlspecialchars($item['title']); ?></h3>
                                            
                                            <div class="mb-3">
                                                <?php if (!empty($item['author'])): ?>
                                                    <span class="badge bg-primary me-2">
                                                        <i class="bi bi-person me-1"></i><?php echo htmlspecialchars($item['author']); ?>
                                                    </span>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($item['publish_date'])): ?>
                                                    <span class="badge bg-secondary">
                                                        <i class="bi bi-calendar me-1"></i><?php echo date('F j, Y', strtotime($item['publish_date'])); ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <p class="card-text text-muted mb-4"><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
                                            
                                            <?php if (!empty($item['video_url'])): ?>
                                                <button class="btn btn-primary" onclick="playVideo('<?php echo htmlspecialchars($item['video_url']); ?>')">
                                                    <i class="bi bi-play-circle me-2"></i>Watch Presentation
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0"><?php echo getContent('footer_text', $conn, '© 2025 ModernSite. All rights reserved.'); ?></p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="social-icon" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-icon" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="social-icon" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-icon" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Video Modal -->
    <div class="modal fade" id="videoModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="ratio ratio-16x9">
                        <iframe id="videoFrame" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script src="script.js"></script>
    <script>
        // Play video function
        function playVideo(url) {
            const modal = new bootstrap.Modal(document.getElementById('videoModal'));
            document.getElementById('videoFrame').src = url;
            modal.show();
        }
        
        // Clear video when modal closes
        document.getElementById('videoModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('videoFrame').src = '';
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>

