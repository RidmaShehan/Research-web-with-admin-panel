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
    
    // Set max dimensions for team member photos
    $max_width = 800;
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

// Handle Update Team Member
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_member'])) {
    $id = intval($_POST['member_id']);
    $name = trim($_POST['name']);
    $position = trim($_POST['position']);
    $description = trim($_POST['description']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $linkedin_url = trim($_POST['linkedin_url']);
    
    // Get current image path
    $stmt = $conn->prepare("SELECT image_path FROM team_members WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $current_member = $result->fetch_assoc();
    $stmt->close();
    
    $image_path = $current_member['image_path'];
    
    // Handle new image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type_check = $_FILES['image']['type'];
        
        if (in_array($file_type_check, $allowed_types)) {
            $file_extension = 'jpeg';
            $new_filename = 'team_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
            $upload_path = '../assets/upload/team/' . $new_filename;
            
            if (compressImage($_FILES['image']['tmp_name'], $upload_path, 80)) {
                // Delete old image if exists
                if (!empty($image_path) && file_exists('../' . $image_path)) {
                    unlink('../' . $image_path);
                }
                $image_path = 'assets/upload/team/' . $new_filename;
            }
        } else {
            $error = '❌ Only JPG, PNG, GIF, and WebP images are allowed';
        }
    }
    
    if (empty($error)) {
        $stmt = $conn->prepare("UPDATE team_members SET name = ?, position = ?, description = ?, image_path = ?, email = ?, phone = ?, linkedin_url = ? WHERE id = ?");
        $stmt->bind_param("sssssssi", $name, $position, $description, $image_path, $email, $phone, $linkedin_url, $id);
        
        if ($stmt->execute()) {
            $success = '✅ Team member updated successfully!';
        } else {
            $error = '❌ Error updating team member';
        }
        $stmt->close();
    }
}

// Handle Add Team Member
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_member'])) {
    $name = trim($_POST['name']);
    $position = trim($_POST['position']);
    $description = trim($_POST['description']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $linkedin_url = trim($_POST['linkedin_url']);
    $image_path = '';
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type_check = $_FILES['image']['type'];
        
        if (in_array($file_type_check, $allowed_types)) {
            $file_extension = 'jpeg';
            $new_filename = 'team_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
            $upload_path = '../assets/upload/team/' . $new_filename;
            
            if (compressImage($_FILES['image']['tmp_name'], $upload_path, 80)) {
                $image_path = 'assets/upload/team/' . $new_filename;
            }
        } else {
            $error = '❌ Only JPG, PNG, GIF, and WebP images are allowed';
        }
    }
    
    if (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO team_members (name, position, description, image_path, email, phone, linkedin_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $name, $position, $description, $image_path, $email, $phone, $linkedin_url);
        
        if ($stmt->execute()) {
            $success = '✅ Team member added successfully!';
        } else {
            $error = '❌ Error saving team member';
        }
        $stmt->close();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("SELECT image_path FROM team_members WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $member = $result->fetch_assoc();
    $stmt->close();
    
    if ($member && !empty($member['image_path']) && file_exists('../' . $member['image_path'])) {
        unlink('../' . $member['image_path']);
    }
    
    $stmt = $conn->prepare("DELETE FROM team_members WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    
    $success = '✅ Team member deleted successfully!';
}

// Get all team members
$team_members = [];
$result = $conn->query("SELECT * FROM team_members ORDER BY display_order ASC, created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $team_members[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Management - Admin Panel</title>
    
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
                    <h2 class="fw-bold"><i class="bi bi-people me-2"></i>Team Management</h2>
                    <p class="text-muted">Manage your team members and their information</p>
                </div>
                <button class="btn btn-success btn-lg" onclick="document.getElementById('addMemberForm').scrollIntoView({behavior: 'smooth'})">
                    <i class="bi bi-person-plus me-2"></i>Add New Member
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
            
            <!-- Add New Member -->
            <div class="card mb-4" id="addMemberForm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Add New Team Member</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Full Name *</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Position/Title *</label>
                                <input type="text" class="form-control" name="position" placeholder="e.g., CEO, Marketing Manager" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description/Bio</label>
                            <textarea class="form-control" name="description" rows="3" placeholder="Brief description about the team member"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Profile Photo</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                            <small class="text-muted">Upload a professional photo - will be automatically compressed (max 800x800px)</small>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" class="form-control" name="email" placeholder="name@company.com">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Phone Number</label>
                                <input type="tel" class="form-control" name="phone" placeholder="+1 (555) 123-4567">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">LinkedIn Profile URL</label>
                                <input type="url" class="form-control" name="linkedin_url" placeholder="https://www.linkedin.com/in/username">
                            </div>
                        </div>
                        
                        <button type="submit" name="add_member" class="btn btn-success btn-lg">
                            <i class="bi bi-person-plus me-2"></i>Add Team Member
                        </button>
                        <button type="reset" class="btn btn-outline-secondary btn-lg ms-2">
                            <i class="bi bi-x-circle me-2"></i>Clear Form
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Team Members List -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-people-fill me-2"></i>Team Members (<?php echo count($team_members); ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($team_members)): ?>
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-people" style="font-size: 4rem;"></i>
                            <p class="mt-3">No team members yet. Add your first team member above!</p>
                        </div>
                    <?php else: ?>
                        <div class="row g-4">
                            <?php foreach ($team_members as $member): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="card h-100 shadow-sm">
                                        <?php if (!empty($member['image_path'])): ?>
                                            <img src="../<?php echo htmlspecialchars($member['image_path']); ?>" 
                                                 class="card-img-top" 
                                                 alt="<?php echo htmlspecialchars($member['name']); ?>"
                                                 style="height: 300px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-gradient text-white d-flex align-items-center justify-content-center" 
                                                 style="height: 300px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                                <i class="bi bi-person-circle" style="font-size: 8rem; opacity: 0.5;"></i>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="card-body">
                                            <h5 class="card-title mb-1"><?php echo htmlspecialchars($member['name']); ?></h5>
                                            <p class="text-primary mb-2"><strong><?php echo htmlspecialchars($member['position']); ?></strong></p>
                                            
                                            <?php if (!empty($member['description'])): ?>
                                                <p class="card-text text-muted small mb-3"><?php echo htmlspecialchars(substr($member['description'], 0, 100)); ?>...</p>
                                            <?php endif; ?>
                                            
                                            <div class="mb-2">
                                                <?php if (!empty($member['email'])): ?>
                                                    <small class="d-block text-muted">
                                                        <i class="bi bi-envelope me-1"></i>
                                                        <a href="mailto:<?php echo htmlspecialchars($member['email']); ?>" class="text-decoration-none">
                                                            <?php echo htmlspecialchars($member['email']); ?>
                                                        </a>
                                                    </small>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($member['phone'])): ?>
                                                    <small class="d-block text-muted">
                                                        <i class="bi bi-telephone me-1"></i>
                                                        <a href="tel:<?php echo htmlspecialchars($member['phone']); ?>" class="text-decoration-none">
                                                            <?php echo htmlspecialchars($member['phone']); ?>
                                                        </a>
                                                    </small>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($member['linkedin_url'])): ?>
                                                    <small class="d-block">
                                                        <a href="<?php echo htmlspecialchars($member['linkedin_url']); ?>" 
                                                           target="_blank" 
                                                           class="text-decoration-none">
                                                            <i class="bi bi-linkedin me-1"></i>LinkedIn Profile
                                                        </a>
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <div class="d-grid gap-2">
                                                <button class="btn btn-sm btn-primary" onclick='editMember(<?php echo json_encode($member); ?>)'>
                                                    <i class="bi bi-pencil me-1"></i>Edit Member
                                                </button>
                                                <a href="?delete=<?php echo $member['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Are you sure you want to delete this team member?')">
                                                    <i class="bi bi-trash me-1"></i>Delete Member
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
    
    <!-- Edit Member Modal -->
    <div class="modal fade" id="editMemberModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Team Member</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data" id="editForm">
                    <div class="modal-body">
                        <input type="hidden" name="member_id" id="edit_member_id">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Full Name *</label>
                                <input type="text" class="form-control" name="name" id="edit_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Position/Title *</label>
                                <input type="text" class="form-control" name="position" id="edit_position" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description/Bio</label>
                            <textarea class="form-control" name="description" id="edit_description" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Profile Photo</label>
                            <div id="current_image_preview" class="mb-2"></div>
                            <input type="file" class="form-control" name="image" accept="image/*">
                            <small class="text-muted">Leave empty to keep current photo, or upload new one</small>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" class="form-control" name="email" id="edit_email">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Phone Number</label>
                                <input type="tel" class="form-control" name="phone" id="edit_phone">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">LinkedIn Profile URL</label>
                                <input type="url" class="form-control" name="linkedin_url" id="edit_linkedin_url">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_member" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/admin-script.js"></script>
    <script>
        function editMember(member) {
            // Populate form fields
            document.getElementById('edit_member_id').value = member.id;
            document.getElementById('edit_name').value = member.name;
            document.getElementById('edit_position').value = member.position;
            document.getElementById('edit_description').value = member.description || '';
            document.getElementById('edit_email').value = member.email || '';
            document.getElementById('edit_phone').value = member.phone || '';
            document.getElementById('edit_linkedin_url').value = member.linkedin_url || '';
            
            // Show current image if exists
            const imagePreview = document.getElementById('current_image_preview');
            if (member.image_path) {
                imagePreview.innerHTML = `
                    <div class="text-center">
                        <img src="../${member.image_path}" alt="Current photo" 
                             style="max-height: 150px; border-radius: 8px;" class="mb-2">
                        <p class="small text-muted">Current photo</p>
                    </div>
                `;
            } else {
                imagePreview.innerHTML = '<p class="small text-muted">No photo uploaded yet</p>';
            }
            
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('editMemberModal'));
            modal.show();
        }
    </script>
</body>
</html>

