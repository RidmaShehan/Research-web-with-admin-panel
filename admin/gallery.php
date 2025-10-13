<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

$success = '';
$error = '';

// Function to compress and resize image
function compressImage($source, $destination, $quality = 75) {
    $info = getimagesize($source);
    $mime = $info['mime'];
    
    switch ($mime) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($source);
            break;
        case 'image/png':
            $image = imagecreatefrompng($source);
            break;
        case 'image/gif':
            $image = imagecreatefromgif($source);
            break;
        case 'image/webp':
            $image = imagecreatefromwebp($source);
            break;
        default:
            return false;
    }
    
    // Get original dimensions
    $width = imagesx($image);
    $height = imagesy($image);
    
    // Set max dimensions
    $max_width = 1920;
    $max_height = 1080;
    
    // Calculate new dimensions
    if ($width > $max_width || $height > $max_height) {
        $ratio = min($max_width / $width, $max_height / $height);
        $new_width = intval($width * $ratio);
        $new_height = intval($height * $ratio);
        
        $resized = imagecreatetruecolor($new_width, $new_height);
        
        // Preserve transparency for PNG and GIF
        if ($mime == 'image/png' || $mime == 'image/gif') {
            imagecolortransparent($resized, imagecolorallocatealpha($resized, 0, 0, 0, 127));
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
        }
        
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
        imagedestroy($image);
        $image = $resized;
    }
    
    // Save compressed image
    imagejpeg($image, $destination, $quality);
    imagedestroy($image);
    
    return true;
}

// Handle Add Gallery Item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_item'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $file_type = $_POST['file_type'];
    $video_url = trim($_POST['video_url']);
    
    if ($file_type == 'image' && isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type_check = $_FILES['image']['type'];
        
        if (in_array($file_type_check, $allowed_types)) {
            $file_extension = 'jpeg'; // Always save as JPEG after compression
            $new_filename = 'gallery_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
            $upload_path = '../assets/upload/gallery/' . $new_filename;
            
            // Compress and upload
            if (compressImage($_FILES['image']['tmp_name'], $upload_path, 75)) {
                $relative_path = 'assets/upload/gallery/' . $new_filename;
                $stmt = $conn->prepare("INSERT INTO gallery (title, description, file_path, file_type) VALUES (?, ?, ?, 'image')");
                $stmt->bind_param("sss", $title, $description, $relative_path);
                
                if ($stmt->execute()) {
                    $success = '✅ Image added to gallery successfully!';
                } else {
                    $error = '❌ Error saving to database';
                    unlink($upload_path);
                }
                $stmt->close();
            } else {
                $error = '❌ Error compressing image';
            }
        } else {
            $error = '❌ Only JPG, PNG, GIF, and WebP images are allowed';
        }
    } elseif ($file_type == 'video' && !empty($video_url)) {
        // Extract YouTube ID
        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $video_url, $matches);
        $youtube_id = $matches[1] ?? '';
        
        if ($youtube_id) {
            $embed_url = 'https://www.youtube.com/embed/' . $youtube_id . '?autoplay=1&mute=1';
            $thumbnail = 'https://img.youtube.com/vi/' . $youtube_id . '/maxresdefault.jpg';
            
            $stmt = $conn->prepare("INSERT INTO gallery (title, description, file_path, file_type, video_url) VALUES (?, ?, ?, 'video', ?)");
            $stmt->bind_param("ssss", $title, $description, $thumbnail, $embed_url);
            
            if ($stmt->execute()) {
                $success = '✅ Video added to gallery successfully!';
            } else {
                $error = '❌ Error saving video';
            }
            $stmt->close();
        } else {
            $error = '❌ Invalid YouTube URL';
        }
    } else {
        $error = '❌ Please upload an image or provide a valid YouTube URL';
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("SELECT file_path, file_type FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();
    $stmt->close();
    
    if ($item && $item['file_type'] == 'image' && file_exists('../' . $item['file_path'])) {
        unlink('../' . $item['file_path']);
    }
    
    $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    
    $success = '✅ Item deleted successfully!';
}

// Get all gallery items
$gallery_items = [];
$result = $conn->query("SELECT * FROM gallery ORDER BY display_order DESC, created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $gallery_items[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Management - Admin Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/admin-style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        
        <div class="content-area">
            <div class="page-header d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold"><i class="bi bi-images me-2"></i>Gallery Management</h2>
                    <p class="text-muted">Manage photos and videos for your gallery section</p>
                </div>
                <button class="btn btn-success btn-lg" onclick="document.getElementById('addItemForm').scrollIntoView({behavior: 'smooth'})">
                    <i class="bi bi-plus-circle me-2"></i>Add New Item
                </button>
            </div>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <!-- Add New Item -->
            <div class="card mb-4" id="addItemForm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Add New Gallery Item</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Title</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Type</label>
                                <select class="form-select" name="file_type" id="fileType" required>
                                    <option value="image">Image</option>
                                    <option value="video">YouTube Video</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description (Optional)</label>
                            <textarea class="form-control" name="description" rows="2"></textarea>
                        </div>
                        
                        <div id="imageUpload" class="mb-3">
                            <label class="form-label fw-bold">Upload Image</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                            <small class="text-muted">Large images will be automatically compressed and resized (max 1920x1080)</small>
                        </div>
                        
                        <div id="videoUpload" class="mb-3" style="display:none;">
                            <label class="form-label fw-bold">YouTube Video URL</label>
                            <input type="url" class="form-control" name="video_url" placeholder="https://www.youtube.com/watch?v=...">
                            <small class="text-muted">Paste YouTube video URL - it will autoplay when clicked</small>
                        </div>
                        
                        <button type="submit" name="add_item" class="btn btn-success btn-lg">
                            <i class="bi bi-plus-circle me-2"></i>Add to Gallery
                        </button>
                        <button type="reset" class="btn btn-outline-secondary btn-lg ms-2">
                            <i class="bi bi-x-circle me-2"></i>Clear Form
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Gallery Items -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-grid me-2"></i>Gallery Items (<?php echo count($gallery_items); ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($gallery_items)): ?>
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-images" style="font-size: 4rem;"></i>
                            <p class="mt-3">No gallery items yet. Add your first item above!</p>
                        </div>
                    <?php else: ?>
                        <div class="row g-3">
                            <?php foreach ($gallery_items as $item): ?>
                                <div class="col-md-4">
                                    <div class="card h-100">
                                        <?php if ($item['file_type'] == 'image'): ?>
                                            <img src="../<?php echo htmlspecialchars($item['file_path']); ?>" 
                                                 class="card-img-top" alt="<?php echo htmlspecialchars($item['title']); ?>"
                                                 style="height: 200px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="position-relative">
                                                <img src="<?php echo htmlspecialchars($item['file_path']); ?>" 
                                                     class="card-img-top" alt="<?php echo htmlspecialchars($item['title']); ?>"
                                                     style="height: 200px; object-fit: cover;">
                                                <div class="position-absolute top-50 start-50 translate-middle">
                                                    <i class="bi bi-play-circle-fill text-white" style="font-size: 4rem; opacity: 0.9;"></i>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="card-body">
                                            <h6 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h6>
                                            <?php if (!empty($item['description'])): ?>
                                                <p class="card-text small text-muted"><?php echo htmlspecialchars($item['description']); ?></p>
                                            <?php endif; ?>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-<?php echo $item['file_type'] == 'image' ? 'primary' : 'danger'; ?>">
                                                    <i class="bi bi-<?php echo $item['file_type'] == 'image' ? 'image' : 'play-btn'; ?> me-1"></i>
                                                    <?php echo ucfirst($item['file_type']); ?>
                                                </span>
                                                <a href="?delete=<?php echo $item['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Are you sure you want to delete this item?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/admin-script.js"></script>
    <script>
        // Toggle between image and video upload
        document.getElementById('fileType').addEventListener('change', function() {
            const imageUpload = document.getElementById('imageUpload');
            const videoUpload = document.getElementById('videoUpload');
            
            if (this.value === 'video') {
                imageUpload.style.display = 'none';
                videoUpload.style.display = 'block';
                imageUpload.querySelector('input').required = false;
                videoUpload.querySelector('input').required = true;
            } else {
                imageUpload.style.display = 'block';
                videoUpload.style.display = 'none';
                imageUpload.querySelector('input').required = true;
                videoUpload.querySelector('input').required = false;
            }
        });
    </script>
</body>
</html>

