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
        if (isset($_POST['action'])) {
            $title = trim($_POST['title']);
            $description = trim($_POST['description']);
            $icon = trim($_POST['icon']);
            
            // Validation
            if (empty($title) || empty($description) || empty($icon)) {
                $error = '❌ All fields are required';
            } else {
                if ($_POST['action'] == 'add') {
                    $stmt = $conn->prepare("INSERT INTO features (title, description, icon) VALUES (?, ?, ?)");
                    if ($stmt) {
                        $stmt->bind_param("sss", $title, $description, $icon);
                        if ($stmt->execute()) {
                            $success = '✅ Feature added successfully! It\'s now live on your website.';
                        } else {
                            $error = '❌ Error adding feature';
                        }
                        $stmt->close();
                    }
                } elseif ($_POST['action'] == 'edit') {
                    $id = intval($_POST['id']);
                    $stmt = $conn->prepare("UPDATE features SET title = ?, description = ?, icon = ? WHERE id = ?");
                    if ($stmt) {
                        $stmt->bind_param("sssi", $title, $description, $icon, $id);
                        if ($stmt->execute()) {
                            $success = '✅ Feature updated successfully! Changes are live.';
                        } else {
                            $error = '❌ Error updating feature';
                        }
                        $stmt->close();
                    }
                }
            }
        }
    } catch (Exception $e) {
        $error = '❌ An error occurred. Please try again.';
    }
}

// Handle delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM features WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header('Location: features.php?deleted=1');
    exit;
}

// Get all features
$features = $conn->query("SELECT * FROM features ORDER BY id DESC");

// Get feature for editing
$edit_feature = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM features WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_feature = $result->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Features - Admin Panel</title>
    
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
                <h2 class="fw-bold">Manage Features</h2>
                <p class="text-muted">Add, edit, or delete website features</p>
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
            
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <?php echo $edit_feature ? 'Edit Feature' : 'Add New Feature'; ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <input type="hidden" name="action" value="<?php echo $edit_feature ? 'edit' : 'add'; ?>">
                                <?php if ($edit_feature): ?>
                                    <input type="hidden" name="id" value="<?php echo $edit_feature['id']; ?>">
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" name="title" 
                                           value="<?php echo $edit_feature ? htmlspecialchars($edit_feature['title']) : ''; ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="description" rows="3" required><?php echo $edit_feature ? htmlspecialchars($edit_feature['description']) : ''; ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Icon (Bootstrap Icon class)</label>
                                    <input type="text" class="form-control" name="icon" 
                                           value="<?php echo $edit_feature ? htmlspecialchars($edit_feature['icon']) : 'bi-star'; ?>" required>
                                    <small class="text-muted">Example: bi-lightning-charge-fill</small>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi <?php echo $edit_feature ? 'bi-save' : 'bi-plus-circle'; ?> me-2"></i>
                                        <?php echo $edit_feature ? 'Update' : 'Add'; ?> Feature
                                    </button>
                                    <?php if ($edit_feature): ?>
                                        <a href="features.php" class="btn btn-secondary">Cancel</a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Existing Features</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <?php
                                if ($features->num_rows > 0) {
                                    while ($feature = $features->fetch_assoc()) {
                                        echo '<div class="col-md-6">';
                                        echo '  <div class="feature-item">';
                                        echo '    <div class="d-flex align-items-start">';
                                        echo '      <div class="feature-icon me-3">';
                                        echo '        <i class="' . htmlspecialchars($feature['icon']) . '"></i>';
                                        echo '      </div>';
                                        echo '      <div class="flex-grow-1">';
                                        echo '        <h6 class="mb-1">' . htmlspecialchars($feature['title']) . '</h6>';
                                        echo '        <p class="text-muted small mb-2">' . htmlspecialchars($feature['description']) . '</p>';
                                        echo '        <div class="btn-group btn-group-sm">';
                                        echo '          <a href="features.php?edit=' . $feature['id'] . '" class="btn btn-outline-primary">';
                                        echo '            <i class="bi bi-pencil"></i> Edit';
                                        echo '          </a>';
                                        echo '          <a href="features.php?action=delete&id=' . $feature['id'] . '" class="btn btn-outline-danger" onclick="return confirm(\'Delete this feature?\')">';
                                        echo '            <i class="bi bi-trash"></i> Delete';
                                        echo '          </a>';
                                        echo '        </div>';
                                        echo '      </div>';
                                        echo '    </div>';
                                        echo '  </div>';
                                        echo '</div>';
                                    }
                                } else {
                                    echo '<div class="col-12 text-center py-4">';
                                    echo '  <i class="bi bi-inbox display-1 text-muted"></i>';
                                    echo '  <p class="text-muted mt-3">No features yet. Add your first feature!</p>';
                                    echo '</div>';
                                }
                                ?>
                            </div>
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

