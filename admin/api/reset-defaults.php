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
        // Default site content
        $default_content = [
            ['site_title', 'ModernSite', 'text'],
            ['hero_title', 'Welcome to the Future', 'text'],
            ['hero_subtitle', 'Experience modern design with cutting-edge technology. Simple, elegant, and powerful.', 'textarea'],
            ['hero_btn1_text', 'Get Started', 'text'],
            ['hero_btn2_text', 'Learn More', 'text'],
            ['features_title', 'Amazing Features', 'text'],
            ['features_subtitle', 'Everything you need in one place', 'text'],
            ['about_title', 'About Our Project', 'text'],
            ['about_subtitle', 'We believe in creating experiences that are both beautiful and functional.', 'text'],
            ['about_description', 'Our modern approach combines cutting-edge design principles with proven technologies. We focus on simplicity, elegance, and user experience to deliver solutions that truly make a difference.', 'textarea'],
            ['about_stat1_number', '10k+', 'text'],
            ['about_stat1_label', 'Happy Users', 'text'],
            ['about_stat2_number', '99.9%', 'text'],
            ['about_stat2_label', 'Uptime', 'text'],
            ['contact_title', 'Get In Touch', 'text'],
            ['contact_subtitle', 'Have a question? We\'d love to hear from you.', 'text'],
            ['footer_text', '© 2025 ModernSite. All rights reserved.', 'text']
        ];
        
        // Clear existing content
        $conn->query("DELETE FROM site_content");
        
        // Insert default content
        $stmt = $conn->prepare("INSERT INTO site_content (content_key, content_value, content_type) VALUES (?, ?, ?)");
        
        foreach ($default_content as $content) {
            $stmt->bind_param("sss", $content[0], $content[1], $content[2]);
            $stmt->execute();
        }
        $stmt->close();
        
        // Reset features to defaults
        $conn->query("DELETE FROM features");
        
        $default_features = [
            ['Lightning Fast', 'Optimized performance for the best user experience. Speed matters.', 'bi-lightning-charge-fill'],
            ['Secure & Safe', 'Your data is protected with industry-leading security measures.', 'bi-shield-check'],
            ['Responsive Design', 'Perfect experience on any device, from mobile to desktop.', 'bi-phone'],
            ['Modern Design', 'Clean and contemporary interface that users love.', 'bi-palette'],
            ['Easy to Use', 'Intuitive interface designed for everyone, no learning curve.', 'bi-code-slash'],
            ['Made with Love', 'Crafted with attention to detail and passion for excellence.', 'bi-heart-fill']
        ];
        
        $stmt = $conn->prepare("INSERT INTO features (title, description, icon) VALUES (?, ?, ?)");
        
        foreach ($default_features as $feature) {
            $stmt->bind_param("sss", $feature[0], $feature[1], $feature[2]);
            $stmt->execute();
        }
        $stmt->close();
        
        // Delete uploaded images (optional - you can comment this out if you want to keep images)
        $uploads_dir = '../../uploads/images/';
        if (is_dir($uploads_dir)) {
            $files = glob($uploads_dir . '*');
            foreach ($files as $file) {
                if (is_file($file) && basename($file) !== '.gitkeep') {
                    unlink($file);
                }
            }
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Site content has been reset to defaults successfully!'
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error resetting to defaults: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

