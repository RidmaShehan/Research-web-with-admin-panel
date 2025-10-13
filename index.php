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

// Get all features
$features = [];
try {
    $features_result = $conn->query("SELECT * FROM features ORDER BY id");
    if ($features_result) {
        while ($row = $features_result->fetch_assoc()) {
            $features[] = $row;
        }
    }
} catch (Exception $e) {
    // Continue with empty features
}

// Get gallery items
$gallery_items = [];
try {
    if (tableExists($conn, 'gallery')) {
        $gallery_result = $conn->query("SELECT * FROM gallery ORDER BY display_order DESC, created_at DESC LIMIT 12");
        if ($gallery_result) {
            while ($row = $gallery_result->fetch_assoc()) {
                $gallery_items[] = $row;
            }
        }
    }
} catch (Exception $e) {
    // Continue with empty gallery
}

// Get research items
$research_items = [];
try {
    if (tableExists($conn, 'research')) {
        $research_result = $conn->query("SELECT * FROM research ORDER BY publish_date DESC, created_at DESC LIMIT 6");
        if ($research_result) {
            while ($row = $research_result->fetch_assoc()) {
                $research_items[] = $row;
            }
        }
    }
} catch (Exception $e) {
    // Continue with empty research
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

// Track visitor (silently fail if error)
try {
    if (tableExists($conn, 'visitors')) {
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $user_agent = $_SERVER['HTTP_USER_AGENT'];
        $stmt = $conn->prepare("INSERT INTO visitors (ip_address, user_agent) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param("ss", $ip_address, $user_agent);
            $stmt->execute();
            $stmt->close();
        }
    }
} catch (Exception $e) {
    // Silently fail - visitor tracking is not critical
}

// Get content with defaults
$site_title = getContent('site_title', $conn, 'ModernSite');
$site_logo = getContent('site_logo', $conn, '');
$hero_title = getContent('hero_title', $conn, 'Welcome to the Future');
$hero_subtitle = getContent('hero_subtitle', $conn, 'Experience modern design with cutting-edge technology. Simple, elegant, and powerful.');
$hero_image = getContent('hero_image', $conn, '');
$hero_btn1 = getContent('hero_btn1_text', $conn, 'Get Started');
$hero_btn2 = getContent('hero_btn2_text', $conn, 'Learn More');
$features_title = getContent('features_title', $conn, 'Amazing Features');
$features_subtitle = getContent('features_subtitle', $conn, 'Everything you need in one place');
$about_title = getContent('about_title', $conn, 'About Our Project');
$about_subtitle = getContent('about_subtitle', $conn, 'We believe in creating experiences that are both beautiful and functional.');
$about_description = getContent('about_description', $conn, 'Our modern approach combines cutting-edge design principles with proven technologies. We focus on simplicity, elegance, and user experience to deliver solutions that truly make a difference.');
$about_stat1_num = getContent('about_stat1_number', $conn, '10k+');
$about_stat1_label = getContent('about_stat1_label', $conn, 'Happy Users');
$about_stat2_num = getContent('about_stat2_number', $conn, '99.9%');
$about_stat2_label = getContent('about_stat2_label', $conn, 'Uptime');
$contact_title = getContent('contact_title', $conn, 'Get In Touch');
$contact_subtitle = getContent('contact_subtitle', $conn, 'Have a question? We\'d love to hear from you.');
$footer_text = getContent('footer_text', $conn, '© 2025 ModernSite. All rights reserved.');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_title; ?></title>
    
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
            <a class="navbar-brand fw-bold" href="#home">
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
                        <a class="nav-link active" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="research-page.php">Research</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="team-page.php">Team</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6 text-white" data-aos="fade-right">
                    <h1 class="display-2 fw-bold mb-4"><?php echo $hero_title; ?></h1>
                    <p class="lead mb-4"><?php echo $hero_subtitle; ?></p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#features" class="btn btn-light btn-lg px-4"><?php echo $hero_btn1; ?></a>
                        <a href="#about" class="btn btn-outline-light btn-lg px-4"><?php echo $hero_btn2; ?></a>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="hero-image">
                        <?php if (!empty($hero_image)): ?>
                            <img src="<?php echo htmlspecialchars($hero_image); ?>" alt="Hero Image" style="max-width: 100%; height: auto; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
                        <?php else: ?>
                            <i class="bi bi-laptop display-1"></i>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <i class="bi bi-chevron-down"></i>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-4 fw-bold mb-3"><?php echo $features_title; ?></h2>
                <p class="lead text-muted"><?php echo $features_subtitle; ?></p>
            </div>
            <div class="row g-4">
                <?php 
                if (count($features) > 0) {
                    $delay = 100;
                    foreach ($features as $feature): 
                ?>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                    <div class="feature-card">
                        <div class="icon-box mb-3">
                            <i class="<?php echo htmlspecialchars($feature['icon']); ?>"></i>
                        </div>
                        <h4 class="mb-3"><?php echo htmlspecialchars($feature['title']); ?></h4>
                        <p class="text-muted"><?php echo htmlspecialchars($feature['description']); ?></p>
                    </div>
                </div>
                <?php 
                    $delay += 100;
                    if ($delay > 300) $delay = 100;
                    endforeach;
                } else {
                    // Default features if none in database
                    $default_features = [
                        ['icon' => 'bi-lightning-charge-fill', 'title' => 'Lightning Fast', 'desc' => 'Optimized performance for the best user experience.'],
                        ['icon' => 'bi-shield-check', 'title' => 'Secure & Safe', 'desc' => 'Your data is protected with industry-leading security.'],
                        ['icon' => 'bi-phone', 'title' => 'Responsive Design', 'desc' => 'Perfect experience on any device.']
                    ];
                    $delay = 100;
                    foreach ($default_features as $feat):
                ?>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                    <div class="feature-card">
                        <div class="icon-box mb-3">
                            <i class="<?php echo $feat['icon']; ?>"></i>
                        </div>
                        <h4 class="mb-3"><?php echo $feat['title']; ?></h4>
                        <p class="text-muted"><?php echo $feat['desc']; ?></p>
                    </div>
                </div>
                <?php 
                    $delay += 100;
                    endforeach;
                }
                ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                    <div class="about-image">
                        <i class="bi bi-layers display-1"></i>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <h2 class="display-4 fw-bold mb-4"><?php echo $about_title; ?></h2>
                    <p class="lead mb-4"><?php echo $about_subtitle; ?></p>
                    <p class="text-muted mb-4">
                        <?php echo nl2br($about_description); ?>
                    </p>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-box">
                                <h3 class="fw-bold mb-0"><?php echo $about_stat1_num; ?></h3>
                                <p class="text-muted mb-0"><?php echo $about_stat1_label; ?></p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <h3 class="fw-bold mb-0"><?php echo $about_stat2_num; ?></h3>
                                <p class="text-muted mb-0"><?php echo $about_stat2_label; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <?php if (!empty($gallery_items)): ?>
    <section id="gallery" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-4 fw-bold mb-3">Gallery</h2>
                <p class="lead text-muted">Explore our visual collection</p>
            </div>
            <div class="row g-4">
                <?php foreach ($gallery_items as $item): ?>
                    <div class="col-md-4 col-sm-6" data-aos="fade-up">
                        <div class="card h-100 border-0 shadow-sm gallery-item" 
                             <?php if ($item['file_type'] == 'video'): ?>
                             data-video="<?php echo htmlspecialchars($item['video_url']); ?>"
                             style="cursor: pointer;"
                             <?php endif; ?>>
                            <div class="position-relative">
                                <img src="<?php echo htmlspecialchars($item['file_path']); ?>" 
                                     class="card-img-top" 
                                     alt="<?php echo htmlspecialchars($item['title']); ?>"
                                     style="height: 250px; object-fit: cover;">
                                <?php if ($item['file_type'] == 'video'): ?>
                                    <div class="position-absolute top-50 start-50 translate-middle">
                                        <i class="bi bi-play-circle-fill text-white" style="font-size: 3rem; opacity: 0.9;"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h5>
                                <?php if (!empty($item['description'])): ?>
                                    <p class="card-text text-muted small"><?php echo htmlspecialchars($item['description']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- View All Button -->
            <div class="text-center mt-5" data-aos="fade-up">
                <p class="text-muted mb-3">Showing <?php echo count($gallery_items); ?> items</p>
                <button class="btn btn-primary btn-lg px-5" onclick="alert('Gallery section - All items are displayed!')">
                    <i class="bi bi-grid-3x3-gap me-2"></i>Explore Gallery
                </button>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Research Section -->
    <?php if (!empty($research_items)): ?>
    <section id="research" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-4 fw-bold mb-3">Research & Publications</h2>
                <p class="lead text-muted">Our latest research and findings</p>
            </div>
            <div class="row g-4">
                <?php foreach ($research_items as $item): ?>
                    <div class="col-md-6" data-aos="fade-up">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <?php if (!empty($item['image_path'])): ?>
                                        <img src="<?php echo htmlspecialchars($item['image_path']); ?>" 
                                             class="img-fluid h-100 w-100" 
                                             alt="<?php echo htmlspecialchars($item['title']); ?>"
                                             style="object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-gradient h-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                            <i class="bi bi-journal-text text-white" style="font-size: 3rem;"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h5>
                                        <p class="card-text text-muted small"><?php echo substr(htmlspecialchars($item['description']), 0, 150); ?>...</p>
                                        <?php if (!empty($item['author'])): ?>
                                            <p class="mb-2"><small class="text-muted"><i class="bi bi-person me-1"></i><?php echo htmlspecialchars($item['author']); ?></small></p>
                                        <?php endif; ?>
                                        <?php if (!empty($item['publish_date'])): ?>
                                            <p class="mb-2"><small class="text-muted"><i class="bi bi-calendar me-1"></i><?php echo date('F j, Y', strtotime($item['publish_date'])); ?></small></p>
                                        <?php endif; ?>
                                        <?php if (!empty($item['video_url'])): ?>
                                            <button class="btn btn-sm btn-outline-primary mt-2" onclick="playVideo('<?php echo htmlspecialchars($item['video_url']); ?>')">
                                                <i class="bi bi-play-circle me-1"></i>Watch Presentation
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- View All Research Button -->
            <div class="text-center mt-5" data-aos="fade-up">
                <a href="research-page.php" class="btn btn-primary btn-lg px-5">
                    <i class="bi bi-journal-text me-2"></i>View All Research & Publications
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Team Section -->
    <?php if (!empty($team_members)): ?>
    <section id="team" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-4 fw-bold mb-3">Our Team</h2>
                <p class="lead text-muted">Meet the amazing people behind our success</p>
            </div>
            <div class="row g-4">
                <?php foreach ($team_members as $member): ?>
                    <div class="col-md-6 col-lg-4" data-aos="fade-up">
                        <div class="card h-100 border-0 shadow-sm team-card">
                            <div class="position-relative">
                                <?php if (!empty($member['image_path'])): ?>
                                    <img src="<?php echo htmlspecialchars($member['image_path']); ?>" 
                                         class="card-img-top" 
                                         alt="<?php echo htmlspecialchars($member['name']); ?>"
                                         style="height: 350px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-gradient text-white d-flex align-items-center justify-content-center" 
                                         style="height: 350px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                        <i class="bi bi-person-circle" style="font-size: 8rem; opacity: 0.5;"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="card-body text-center">
                                <h4 class="card-title mb-1"><?php echo htmlspecialchars($member['name']); ?></h4>
                                <p class="text-primary mb-3"><strong><?php echo htmlspecialchars($member['position']); ?></strong></p>
                                
                                <?php if (!empty($member['description'])): ?>
                                    <p class="card-text text-muted mb-3"><?php echo htmlspecialchars($member['description']); ?></p>
                                <?php endif; ?>
                                
                                <div class="d-flex justify-content-center gap-3 mb-3">
                                    <?php if (!empty($member['email'])): ?>
                                        <a href="mailto:<?php echo htmlspecialchars($member['email']); ?>" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Send Email">
                                            <i class="bi bi-envelope"></i>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($member['phone'])): ?>
                                        <a href="tel:<?php echo htmlspecialchars($member['phone']); ?>" 
                                           class="btn btn-sm btn-outline-success" 
                                           title="Call">
                                            <i class="bi bi-telephone"></i>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($member['linkedin_url'])): ?>
                                        <a href="<?php echo htmlspecialchars($member['linkedin_url']); ?>" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="LinkedIn Profile">
                                            <i class="bi bi-linkedin"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if (!empty($member['email']) || !empty($member['phone'])): ?>
                                    <div class="small text-muted">
                                        <?php if (!empty($member['email'])): ?>
                                            <div class="mb-1">
                                                <i class="bi bi-envelope-fill me-1"></i>
                                                <?php echo htmlspecialchars($member['email']); ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($member['phone'])): ?>
                                            <div>
                                                <i class="bi bi-telephone-fill me-1"></i>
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
            
            <!-- View All Team Button -->
            <div class="text-center mt-5" data-aos="fade-up">
                <a href="team-page.php" class="btn btn-primary btn-lg px-5">
                    <i class="bi bi-people me-2"></i>View Full Team
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Contact Section -->
    <section id="contact" class="py-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-5" data-aos="fade-up">
                        <h2 class="display-4 fw-bold mb-3"><?php echo $contact_title; ?></h2>
                        <p class="lead text-muted"><?php echo $contact_subtitle; ?></p>
                    </div>
                    <div class="contact-form" data-aos="fade-up">
                        <form id="contactForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control form-control-lg" placeholder="Your Name" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" class="form-control form-control-lg" placeholder="Your Email" required>
                                </div>
                                <div class="col-12">
                                    <input type="text" name="subject" class="form-control form-control-lg" placeholder="Subject" required>
                                </div>
                                <div class="col-12">
                                    <textarea name="message" class="form-control form-control-lg" rows="5" placeholder="Your Message" required></textarea>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary btn-lg px-5">Send Message</button>
                                </div>
                            </div>
                            <div id="formMessage" class="mt-3 text-center"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0"><?php echo $footer_text; ?></p>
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
    
    <!-- Custom JS -->
    <script src="script.js"></script>
    <script>
        // Gallery video click handler
        document.querySelectorAll('.gallery-item[data-video]').forEach(item => {
            item.addEventListener('click', function() {
                const videoUrl = this.getAttribute('data-video');
                playVideo(videoUrl);
            });
        });
        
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
        
        // Gallery hover effects
        document.querySelectorAll('.gallery-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
                this.style.transition = 'transform 0.3s ease';
            });
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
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
