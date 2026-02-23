<?php
// Start session management
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// InfinityFree database credentials for SIH project
$host   = "sql107.infinityfree.com";   // Host from MySQL Databases
$user   = "if0_41196114";              // Your InfinityFree MySQL username
$pass   = "AM5RlhTPgwx";               // Your InfinityFree MySQL password
$dbname = "if0_41196114_sih";          // Your SIH project database name

// Create a new database connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check the connection
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("There was an issue connecting to the database. Please try again later.");
}

// Set UTF-8 character encoding
if (!$conn->set_charset("utf8")) {
    error_log("Error setting charset: " . $conn->error);
    die("There was an issue setting up the database. Please contact support.");
}

// Helper functions for session management
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
?>