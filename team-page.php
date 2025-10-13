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

// Get team members
$team_members = [];
try {
    if (tableExists($conn, 'team_members')) {
        $team_result = $conn->query("SELECT * FROM team_members ORDER BY display_order ASC, created_at DESC");
        if ($team_result) {
            while ($row = $team_result->fetch_assoc()) {
                $team_members[] = $row;
            }
        }
    }
} catch (Exception $e) {
    // Continue with empty team
}

$site_title = getContent('site_title', $conn, 'ModernSite');
$site_logo = getContent('site_logo', $conn, '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Team - <?php echo $site_title; ?></title>
    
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
                        <a class="nav-link" href="research-page.php">Research</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="team-page.php">Team</a>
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
                    <h1 class="display-2 fw-bold mb-4">Our Team</h1>
                    <p class="lead">Meet the amazing people behind our success</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <?php if (empty($team_members)): ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-people" style="font-size: 5rem;"></i>
                    <p class="mt-3 lead">No team members to display yet.</p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($team_members as $member): ?>
                        <div class="col-md-6 col-lg-4" data-aos="fade-up">
                            <div class="card h-100 border-0 shadow-sm team-card">
                                <div class="position-relative">
                                    <?php if (!empty($member['image_path'])): ?>
                                        <img src="<?php echo htmlspecialchars($member['image_path']); ?>" 
                                             class="card-img-top" 
                                             alt="<?php echo htmlspecialchars($member['name']); ?>"
                                             style="height: 400px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-gradient text-white d-flex align-items-center justify-content-center" 
                                             style="height: 400px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                            <i class="bi bi-person-circle" style="font-size: 10rem; opacity: 0.5;"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="card-body text-center p-4">
                                    <h3 class="card-title mb-2"><?php echo htmlspecialchars($member['name']); ?></h3>
                                    <p class="text-primary mb-3 fw-bold"><?php echo htmlspecialchars($member['position']); ?></p>
                                    
                                    <?php if (!empty($member['description'])): ?>
                                        <p class="card-text text-muted mb-4"><?php echo htmlspecialchars($member['description']); ?></p>
                                    <?php endif; ?>
                                    
                                    <div class="d-flex justify-content-center gap-3 mb-4">
                                        <?php if (!empty($member['email'])): ?>
                                            <a href="mailto:<?php echo htmlspecialchars($member['email']); ?>" 
                                               class="btn btn-outline-primary" 
                                               title="Send Email">
                                                <i class="bi bi-envelope"></i> Email
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($member['phone'])): ?>
                                            <a href="tel:<?php echo htmlspecialchars($member['phone']); ?>" 
                                               class="btn btn-outline-success" 
                                               title="Call">
                                                <i class="bi bi-telephone"></i> Call
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($member['linkedin_url'])): ?>
                                            <a href="<?php echo htmlspecialchars($member['linkedin_url']); ?>" 
                                               target="_blank" 
                                               class="btn btn-outline-primary" 
                                               title="LinkedIn Profile">
                                                <i class="bi bi-linkedin"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if (!empty($member['email']) || !empty($member['phone'])): ?>
                                        <div class="small text-muted border-top pt-3">
                                            <?php if (!empty($member['email'])): ?>
                                                <div class="mb-2">
                                                    <i class="bi bi-envelope-fill me-2"></i>
                                                    <?php echo htmlspecialchars($member['email']); ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($member['phone'])): ?>
                                                <div>
                                                    <i class="bi bi-telephone-fill me-2"></i>
                                                    <?php echo htmlspecialchars($member['phone']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script src="script.js"></script>
    <script>
        // Team card hover effects
        document.querySelectorAll('.team-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
                this.style.transition = 'transform 0.3s ease';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>

