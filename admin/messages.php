<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header('Location: messages.php?deleted=1');
    exit;
}

// Get all messages
$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Admin Panel</title>
    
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
                <h2 class="fw-bold">Contact Messages</h2>
                <p class="text-muted">Manage all contact form submissions</p>
            </div>
            
            <?php if (isset($_GET['deleted'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>Message deleted successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($messages->num_rows > 0) {
                                    while ($msg = $messages->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>" . $msg['id'] . "</td>";
                                        echo "<td>" . htmlspecialchars($msg['name']) . "</td>";
                                        echo "<td>" . htmlspecialchars($msg['email']) . "</td>";
                                        echo "<td>" . htmlspecialchars($msg['subject']) . "</td>";
                                        echo "<td>" . substr(htmlspecialchars($msg['message']), 0, 50) . "...</td>";
                                        echo "<td>" . date('M d, Y', strtotime($msg['created_at'])) . "</td>";
                                        echo "<td>
                                                <button class='btn btn-sm btn-info' onclick='viewMessage(" . $msg['id'] . ")'>
                                                    <i class='bi bi-eye'></i>
                                                </button>
                                                <a href='messages.php?action=delete&id=" . $msg['id'] . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>
                                                    <i class='bi bi-trash'></i>
                                                </a>
                                              </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center'>No messages yet</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- View Message Modal -->
    <div class="modal fade" id="messageModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Message Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="messageContent">
                    Loading...
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/admin-script.js"></script>
    <script>
        function viewMessage(id) {
            const modal = new bootstrap.Modal(document.getElementById('messageModal'));
            
            fetch('api/get-message.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('messageContent').innerHTML = `
                            <p><strong>Name:</strong> ${data.message.name}</p>
                            <p><strong>Email:</strong> ${data.message.email}</p>
                            <p><strong>Subject:</strong> ${data.message.subject}</p>
                            <p><strong>Date:</strong> ${data.message.created_at}</p>
                            <hr>
                            <p><strong>Message:</strong></p>
                            <p>${data.message.message}</p>
                        `;
                    }
                });
            
            modal.show();
        }
    </script>
</body>
</html>

