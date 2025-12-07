<?php
// Start the session
session_start();

// Check if user_id is set and not empty
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    // Redirect to login page if not authenticated
    header("Location: ../index.php"); // adjust path if needed
    exit();
}
error_reporting(0);
// Store user_id in a variable
$session_id = $_SESSION['user_id'];
?>
