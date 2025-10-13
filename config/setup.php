<?php
/**
 * Database Setup Script
 * Run this file once to create the database and tables
 */

// Database configuration
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'modernsite_db';

// Create connection without database
$conn = new mysqli($host, $user, $pass);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db($dbname);

// Create admins table
$sql = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'admins' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create contact_messages table
$sql = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'contact_messages' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create features table
$sql = "CREATE TABLE IF NOT EXISTS features (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'features' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create visitors table
$sql = "CREATE TABLE IF NOT EXISTS visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45),
    user_agent TEXT,
    visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'visitors' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create site_content table
$sql = "CREATE TABLE IF NOT EXISTS site_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content_key VARCHAR(100) UNIQUE NOT NULL,
    content_value TEXT NOT NULL,
    content_type VARCHAR(50) DEFAULT 'text',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'site_content' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create site_settings table
$sql = "CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'site_settings' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Insert default site settings
$sql = "INSERT INTO site_settings (setting_key, setting_value) VALUES ('maintenance_mode', '0') ON DUPLICATE KEY UPDATE setting_key=setting_key";
if ($conn->query($sql) === TRUE) {
    echo "Default site settings inserted successfully<br>";
} else {
    echo "Error inserting settings: " . $conn->error . "<br>";
}

// Create gallery table
$sql = "CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    file_path VARCHAR(500) NOT NULL,
    file_type ENUM('image', 'video') DEFAULT 'image',
    video_url VARCHAR(500),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'gallery' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create research table
$sql = "CREATE TABLE IF NOT EXISTS research (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    image_path VARCHAR(500),
    video_url VARCHAR(500),
    author VARCHAR(100),
    publish_date DATE,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'research' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Create team_members table
$sql = "CREATE TABLE IF NOT EXISTS team_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    position VARCHAR(200) NOT NULL,
    description TEXT,
    image_path VARCHAR(500),
    email VARCHAR(200),
    phone VARCHAR(50),
    linkedin_url VARCHAR(500),
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'team_members' created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// Insert default admin user (username: admin, password: admin123)
$username = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$email = 'admin@modernsite.com';

$sql = "INSERT INTO admins (username, password, email) VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE username=username";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $password, $email);

if ($stmt->execute()) {
    echo "Default admin user created successfully<br>";
    echo "<strong>Username:</strong> admin<br>";
    echo "<strong>Password:</strong> admin123<br>";
    echo "<br><strong style='color: red;'>IMPORTANT: Change the default password after first login!</strong><br>";
} else {
    echo "Error creating admin user: " . $stmt->error . "<br>";
}

// Insert sample features
$features = [
    ['Lightning Fast', 'Optimized performance for the best user experience. Speed matters.', 'bi-lightning-charge-fill'],
    ['Secure & Safe', 'Your data is protected with industry-leading security measures.', 'bi-shield-check'],
    ['Responsive Design', 'Perfect experience on any device, from mobile to desktop.', 'bi-phone'],
    ['Modern Design', 'Clean and contemporary interface that users love.', 'bi-palette'],
    ['Easy to Use', 'Intuitive interface designed for everyone, no learning curve.', 'bi-code-slash'],
    ['Made with Love', 'Crafted with attention to detail and passion for excellence.', 'bi-heart-fill']
];

$stmt = $conn->prepare("INSERT INTO features (title, description, icon) VALUES (?, ?, ?)");

foreach ($features as $feature) {
    $stmt->bind_param("sss", $feature[0], $feature[1], $feature[2]);
    $stmt->execute();
}

echo "<br>Sample features inserted successfully<br>";

// Insert default site content
$site_content = [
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

$stmt = $conn->prepare("INSERT INTO site_content (content_key, content_value, content_type) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE content_key=content_key");

foreach ($site_content as $content) {
    $stmt->bind_param("sss", $content[0], $content[1], $content[2]);
    $stmt->execute();
}

echo "Default site content inserted successfully<br>";

$stmt->close();
$conn->close();

echo "<br><br><strong>Setup completed successfully!</strong><br>";
echo "<a href='../admin/login.php' style='padding: 10px 20px; background: #6366f1; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px;'>Go to Admin Login</a>";
?>

