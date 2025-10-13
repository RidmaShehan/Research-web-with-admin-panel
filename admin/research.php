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
    
    $width = imagesx($image);
    $height = imagesy($image);
    
    $max_width = 1200;
    $max_height = 800;
    
    if ($width > $max_width || $height > $max_height) {
        $ratio = min($max_width / $width, $max_height / $height);
        $new_width = intval($width * $ratio);
        $new_height = intval($height * $ratio);
        
        $resized = imagecreatetruecolor($new_width, $new_height);
        
        if ($mime == 'image/png' || $mime == 'image/gif') {
            imagecolortransparent($resized, imagecolorallocatealpha($resized, 0, 0, 0, 127));
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
        }
        
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
        imagedestroy($image);
        $image = $resized;
    }
    
    imagejpeg($image, $destination, $quality);
    imagedestroy($image);
    
    return true;
}

// Handle Add Research
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_research'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $author = trim($_POST['author']);
    $publish_date = $_POST['publish_date'];
    $video_url = trim($_POST['video_url']);
    $image_path = '';
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type_check = $_FILES['image']['type'];
        
        if (in_array($file_type_check, $allowed_types)) {
            $file_extension = 'jpeg';
            $new_filename = 'research_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
            $upload_path = '../assets/upload/research/' . $new_filename;
            
            if (compressImage($_FILES['image']['tmp_name'], $upload_path, 75)) {
                $image_path = 'assets/upload/research/' . $new_filename;
            }
        }
    }
    
    // Process YouTube URL
    if (!empty($video_url)) {
        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/', $video_url, $matches);
        $youtube_id = $matches[1] ?? '';
        
        if ($youtube_id) {
            $video_url = 'https://www.youtube.com/embed/' . $youtube_id . '?autoplay=1&mute=1';
        } else {
            $video_url = '';
        }
    }
    
    $stmt = $conn->prepare("INSERT INTO research (title, description, image_path, video_url, author, publish_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $title, $description, $image_path, $video_url, $author, $publish_date);
    
    if ($stmt->execute()) {
        $success = '✅ Research item added successfully!';
    } else {
        $error = '❌ Error saving research item';
    }
    $stmt->close();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("SELECT image_path FROM research WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $item = $result->fetch_assoc();
    $stmt->close();
    
    if ($item && !empty($item['image_path']) && file_exists('../' . $item['image_path'])) {
        unlink('../' . $item['image_path']);
    }
    
    $stmt = $conn->prepare("DELETE FROM research WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    
    $success = '✅ Research item deleted successfully!';
}

// Get all research items
$research_items = [];
$result = $conn->query("SELECT * FROM research ORDER BY publish_date DESC, created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $research_items[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Research Management - Admin Panel</title>
    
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
                    <h2 class="fw-bold"><i class="bi bi-journal-text me-2"></i>Research Management</h2>
                    <p class="text-muted">Manage research articles, papers, and publications</p>
                </div>
                <button class="btn btn-success btn-lg" onclick="document.getElementById('addResearchForm').scrollIntoView({behavior: 'smooth'})">
                    <i class="bi bi-plus-circle me-2"></i>Add New Research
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
            
            <!-- Add New Research -->
            <div class="card mb-4" id="addResearchForm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Add New Research</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-bold">Title *</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Publish Date</label>
                                <input type="date" class="form-control" name="publish_date" value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description *</label>
                            <textarea class="form-control" name="description" rows="4" required></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Author Name</label>
                                <input type="text" class="form-control" name="author" placeholder="e.g., Dr. John Smith">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Cover Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                                <small class="text-muted">Optional - Large images will be automatically compressed</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">YouTube Video URL (Optional)</label>
                            <input type="url" class="form-control" name="video_url" placeholder="https://www.youtube.com/watch?v=...">
                            <small class="text-muted">Add a presentation or explanation video</small>
                        </div>
                        
                        <button type="submit" name="add_research" class="btn btn-success btn-lg">
                            <i class="bi bi-plus-circle me-2"></i>Add Research
                        </button>
                        <button type="reset" class="btn btn-outline-secondary btn-lg ms-2">
                            <i class="bi bi-x-circle me-2"></i>Clear Form
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Research Items -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Research Items (<?php echo count($research_items); ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($research_items)): ?>
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-journal-text" style="font-size: 4rem;"></i>
                            <p class="mt-3">No research items yet. Add your first research above!</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Preview</th>
                                        <th>Title</th>
                                        <th>Author</th>
                                        <th>Date</th>
                                        <th>Media</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($research_items as $item): ?>
                                        <tr>
                                            <td>
                                                <?php if (!empty($item['image_path'])): ?>
                                                    <img src="../<?php echo htmlspecialchars($item['image_path']); ?>" 
                                                         alt="Preview" style="width: 80px; height: 60px; object-fit: cover; border-radius: 5px;">
                                                <?php else: ?>
                                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                                         style="width: 80px; height: 60px; border-radius: 5px;">
                                                        <i class="bi bi-file-text"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo substr(htmlspecialchars($item['description']), 0, 80); ?>...</small>
                                            </td>
                                            <td><?php echo htmlspecialchars($item['author'] ?? 'N/A'); ?></td>
                                            <td><?php echo $item['publish_date'] ? date('M d, Y', strtotime($item['publish_date'])) : 'N/A'; ?></td>
                                            <td>
                                                <?php if (!empty($item['image_path'])): ?>
                                                    <span class="badge bg-primary"><i class="bi bi-image me-1"></i>Image</span>
                                                <?php endif; ?>
                                                <?php if (!empty($item['video_url'])): ?>
                                                    <span class="badge bg-danger"><i class="bi bi-play-btn me-1"></i>Video</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="?delete=<?php echo $item['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Are you sure you want to delete this research item?')">
                                                    <i class="bi bi-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/admin-script.js"></script>
</body>
</html>

