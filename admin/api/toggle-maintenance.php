<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Check if site_settings table exists
        if (!tableExists($conn, 'site_settings')) {
            // Create the table if it doesn't exist
            $sql = "CREATE TABLE IF NOT EXISTS site_settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(100) UNIQUE NOT NULL,
                setting_value TEXT NOT NULL,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )";
            
            if (!$conn->query($sql)) {
                echo json_encode(['success' => false, 'message' => 'Failed to create settings table: ' . $conn->error]);
                exit;
            }
        }
        
        // Get the current maintenance mode status
        $stmt = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'maintenance_mode'");
        
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
            exit;
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        
        // Toggle the value
        $new_value = ($row && $row['setting_value'] == '1') ? '0' : '1';
        
        // Update the maintenance mode
        $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES ('maintenance_mode', ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
            exit;
        }
        
        $stmt->bind_param("ss", $new_value, $new_value);
        
        if ($stmt->execute()) {
            $stmt->close();
            echo json_encode([
                'success' => true, 
                'enabled' => $new_value == '1',
                'message' => $new_value == '1' ? 'Maintenance mode enabled' : 'Maintenance mode disabled'
            ]);
        } else {
            $error = $stmt->error;
            $stmt->close();
            echo json_encode(['success' => false, 'message' => 'Failed to update maintenance mode: ' . $error]);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

