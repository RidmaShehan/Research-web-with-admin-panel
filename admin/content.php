<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Handle text content updates
        foreach ($_POST as $key => $value) {
            if ($key !== 'submit') {
                $stmt = $conn->prepare("INSERT INTO site_content (content_key, content_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE content_value = ?");
                if ($stmt) {
                    $stmt->bind_param("sss", $key, $value, $value);
                    $stmt->execute();
                    $stmt->close();
                }
            }
        }
        
        // Handle file uploads
        $upload_dir = '../uploads/images/';
        
        // Handle Site Logo upload
        if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
            $file_type = $_FILES['site_logo']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                $file_extension = pathinfo($_FILES['site_logo']['name'], PATHINFO_EXTENSION);
                $new_filename = 'logo_' . time() . '.' . $file_extension;
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['site_logo']['tmp_name'], $upload_path)) {
                    $relative_path = 'uploads/images/' . $new_filename;
                    $stmt = $conn->prepare("INSERT INTO site_content (content_key, content_value, content_type) VALUES ('site_logo', ?, 'image') ON DUPLICATE KEY UPDATE content_value = ?, content_type = 'image'");
                    $stmt->bind_param("ss", $relative_path, $relative_path);
                    $stmt->execute();
                    $stmt->close();
                }
            } else {
                $error = '❌ Logo must be an image file (JPG, PNG, GIF, WebP, or SVG)';
            }
        }
        
        // Handle Hero Image upload
        if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['hero_image']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                $file_extension = pathinfo($_FILES['hero_image']['name'], PATHINFO_EXTENSION);
                $new_filename = 'hero_' . time() . '.' . $file_extension;
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['hero_image']['tmp_name'], $upload_path)) {
                    $relative_path = 'uploads/images/' . $new_filename;
                    $stmt = $conn->prepare("INSERT INTO site_content (content_key, content_value, content_type) VALUES ('hero_image', ?, 'image') ON DUPLICATE KEY UPDATE content_value = ?, content_type = 'image'");
                    $stmt->bind_param("ss", $relative_path, $relative_path);
                    $stmt->execute();
                    $stmt->close();
                }
            } else {
                $error = '❌ Hero image must be an image file (JPG, PNG, GIF, or WebP)';
            }
        }
        
        if (empty($error)) {
            $success = '✅ Content updated successfully! Changes are now live on the website.';
        }
    } catch (Exception $e) {
        $error = '❌ Error updating content: ' . $e->getMessage();
    }
}

// Fetch all content with error handling
$content = [];
try {
    $content_result = $conn->query("SELECT * FROM site_content ORDER BY id");
    if ($content_result) {
        while ($row = $content_result->fetch_assoc()) {
            $content[$row['content_key']] = $row;
        }
    }
} catch (Exception $e) {
    $error = '❌ Error loading content.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Site Content - Admin Panel</title>
    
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
                <h2 class="fw-bold">Edit Site Content</h2>
                <p class="text-muted">Make changes to your website content in real-time</p>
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
            
            <form method="POST" enctype="multipart/form-data">
                <!-- Site Branding -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-image me-2"></i>Site Branding</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Site Logo</label>
                                <?php if (isset($content['site_logo']) && !empty($content['site_logo']['content_value'])): ?>
                                <div class="mb-2">
                                    <img src="../<?php echo htmlspecialchars($content['site_logo']['content_value']); ?>" 
                                         alt="Current Logo" style="max-height: 60px; background: #f8f9fa; padding: 10px; border-radius: 8px;">
                                    <small class="d-block text-muted mt-1">Current logo</small>
                                </div>
                                <?php endif; ?>
                                <input type="file" class="form-control" name="site_logo" accept="image/*">
                                <small class="text-muted">Upload a logo image (PNG, JPG, GIF, WebP, or SVG) - Recommended: 200x60px</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Hero Section Image</label>
                                <?php if (isset($content['hero_image']) && !empty($content['hero_image']['content_value'])): ?>
                                <div class="mb-2">
                                    <img src="../<?php echo htmlspecialchars($content['hero_image']['content_value']); ?>" 
                                         alt="Current Hero" style="max-height: 100px; border-radius: 8px;">
                                    <small class="d-block text-muted mt-1">Current hero image</small>
                                </div>
                                <?php endif; ?>
                                <input type="file" class="form-control" name="hero_image" accept="image/*">
                                <small class="text-muted">Upload hero image (PNG, JPG, GIF, or WebP) - Recommended: 800x600px</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Hero Section -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-house-door me-2"></i>Hero Section Text</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Site Title</label>
                            <input type="text" class="form-control" name="site_title" 
                                   value="<?php echo htmlspecialchars($content['site_title']['content_value']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Hero Title</label>
                            <input type="text" class="form-control" name="hero_title" 
                                   value="<?php echo htmlspecialchars($content['hero_title']['content_value']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Hero Subtitle</label>
                            <textarea class="form-control" name="hero_subtitle" rows="3" required><?php echo htmlspecialchars($content['hero_subtitle']['content_value']); ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Button 1 Text</label>
                                <input type="text" class="form-control" name="hero_btn1_text" 
                                       value="<?php echo htmlspecialchars($content['hero_btn1_text']['content_value']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Button 2 Text</label>
                                <input type="text" class="form-control" name="hero_btn2_text" 
                                       value="<?php echo htmlspecialchars($content['hero_btn2_text']['content_value']); ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Features Section -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-stars me-2"></i>Features Section</h5>
                        <a href="features.php" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil me-1"></i>Manage Features
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Features Section Title</label>
                            <input type="text" class="form-control" name="features_title" 
                                   value="<?php echo htmlspecialchars($content['features_title']['content_value']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Features Section Subtitle</label>
                            <input type="text" class="form-control" name="features_subtitle" 
                                   value="<?php echo htmlspecialchars($content['features_subtitle']['content_value']); ?>" required>
                        </div>
                    </div>
                </div>

                <!-- About Section -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>About Section</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">About Title</label>
                            <input type="text" class="form-control" name="about_title" 
                                   value="<?php echo htmlspecialchars($content['about_title']['content_value']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">About Subtitle</label>
                            <textarea class="form-control" name="about_subtitle" rows="2" required><?php echo htmlspecialchars($content['about_subtitle']['content_value']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">About Description</label>
                            <textarea class="form-control" name="about_description" rows="4" required><?php echo htmlspecialchars($content['about_description']['content_value']); ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Stat 1 Number</label>
                                    <input type="text" class="form-control" name="about_stat1_number" 
                                           value="<?php echo htmlspecialchars($content['about_stat1_number']['content_value']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Stat 1 Label</label>
                                    <input type="text" class="form-control" name="about_stat1_label" 
                                           value="<?php echo htmlspecialchars($content['about_stat1_label']['content_value']); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Stat 2 Number</label>
                                    <input type="text" class="form-control" name="about_stat2_number" 
                                           value="<?php echo htmlspecialchars($content['about_stat2_number']['content_value']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Stat 2 Label</label>
                                    <input type="text" class="form-control" name="about_stat2_label" 
                                           value="<?php echo htmlspecialchars($content['about_stat2_label']['content_value']); ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Section -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-envelope me-2"></i>Contact Section</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Contact Title</label>
                            <input type="text" class="form-control" name="contact_title" 
                                   value="<?php echo htmlspecialchars($content['contact_title']['content_value']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Contact Subtitle</label>
                            <input type="text" class="form-control" name="contact_subtitle" 
                                   value="<?php echo htmlspecialchars($content['contact_subtitle']['content_value']); ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Footer Section -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-footer me-2"></i>Footer</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Footer Text</label>
                            <input type="text" class="form-control" name="footer_text" 
                                   value="<?php echo htmlspecialchars($content['footer_text']['content_value']); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="text-center mb-4">
                    <button type="submit" name="submit" class="btn btn-primary btn-lg px-5">
                        <i class="bi bi-save me-2"></i>Save All Changes
                    </button>
                    <a href="../index.php" target="_blank" class="btn btn-outline-secondary btn-lg px-5 ms-2">
                        <i class="bi bi-eye me-2"></i>Preview Website
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/admin-script.js"></script>
</body>
</html>

