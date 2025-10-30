<?php
// Start the session
session_start();

// Destroy the session to log out the visitor
session_unset();  // Unset all session variables
session_destroy(); // Destroy the session

// Redirect to the visitor login page
header("Location: login_visitor.php");
exit();
?>
