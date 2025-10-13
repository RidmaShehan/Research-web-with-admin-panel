<?php
/**
 * Database Configuration
 * 
 * Update these settings with your database credentials
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'modernsite_db');

// Error reporting (set to false in production)
define('DB_DEBUG', true);

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    if (DB_DEBUG) {
        $error_message = "Database Connection Failed!<br><br>";
        $error_message .= "<strong>Error:</strong> " . $conn->connect_error . "<br>";
        $error_message .= "<strong>Error Code:</strong> " . $conn->connect_errno . "<br><br>";
        
        if ($conn->connect_errno === 1049) {
            $error_message .= "The database '<strong>" . DB_NAME . "</strong>' does not exist.<br>";
            $error_message .= "Please run the setup script: <a href='/modernsite/config/setup.php' style='color: #6366f1; font-weight: bold;'>Click here to setup database</a>";
        } else {
            $error_message .= "Please check your database credentials in config/database.php";
        }
        
        die("<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 100px auto; padding: 30px; background: #fee; border-left: 4px solid #dc2626; border-radius: 8px;'>" . $error_message . "</div>");
    } else {
        die("Connection failed. Please contact the administrator.");
    }
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");

// Function to check if a table exists
function tableExists($conn, $tableName) {
    $result = $conn->query("SHOW TABLES LIKE '$tableName'");
    return $result && $result->num_rows > 0;
}

?>

