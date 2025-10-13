<?php
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $conn->query("TRUNCATE TABLE visitors");
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Visitor data cleared successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error clearing visitor data']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

