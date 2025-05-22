<?php

// Include the configuration file
require_once 'config.php';

// Attempt to connect to the database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check for connection errors
if ($conn->connect_error) {
    // Log the error to a file or use a more sophisticated error handling mechanism
    error_log("Database connection failed: " . $conn->connect_error);
    // Display a user-friendly message (optional, and consider security implications)
    die("Sorry, we're experiencing some technical difficulties. Please try again later.");
}

// Set the character set to utf8 (optional, but recommended)
if (!$conn->set_charset("utf8")) {
    error_log("Error loading character set utf8: " . $conn->error);
    // Handle error if charset setting fails, though often non-critical
}

// The connection object $conn is now available for use in other scripts
// For example, to use it in another script, you would include this db.php file:
// require_once 'db.php';
// And then you can use the $conn variable.

?>
